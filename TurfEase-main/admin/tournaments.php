<?php
$pageTitle = 'Manage Tournaments';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getDBConnection();

// Handle clear notifications
if (isset($_GET['clear_notifications'])) {
    markNotificationsRead($_SESSION['user_id']);
    
    $params = $_GET;
    unset($params['clear_notifications']);
    $queryString = http_build_query($params);
    
    $redirectUrl = strtok($_SERVER["REQUEST_URI"], '?');
    if (!empty($queryString)) $redirectUrl .= '?' . $queryString;
    
    header("Location: " . $redirectUrl);
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $sportType = sanitize($_POST['sport_type'] ?? '');
        $location = sanitize($_POST['location'] ?? '');
        $startDate = sanitize($_POST['start_date'] ?? '');
        $endDate = sanitize($_POST['end_date'] ?? '');
        $entryFee = floatval($_POST['entry_fee'] ?? 0);
        $prizePool = floatval($_POST['prize_pool'] ?? 0);
        $maxTeams = intval($_POST['max_teams'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        
        if (empty($name) || empty($sportType) || empty($startDate)) {
            setFlash('error', 'Please fill in all required fields.');
            redirect('admin/tournaments.php');
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("
                    INSERT INTO tournaments (name, sport_type, location, start_date, end_date, entry_fee, prize_pool, max_teams, description)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $sportType, $location, $startDate, $endDate, $entryFee, $prizePool, $maxTeams, $description]);
                setFlash('success', 'Tournament added successfully.');
            } else {
                $stmt = $pdo->prepare("
                    UPDATE tournaments SET name=?, sport_type=?, location=?, start_date=?, end_date=?, entry_fee=?, prize_pool=?, max_teams=?, description=?
                    WHERE id=?
                ");
                $stmt->execute([$name, $sportType, $location, $startDate, $endDate, $entryFee, $prizePool, $maxTeams, $description, $id]);
                setFlash('success', 'Tournament updated successfully.');
            }
            redirect('admin/tournaments.php');
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM tournaments WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Tournament deleted successfully.');
        redirect('admin/tournaments.php');
    } elseif ($action === 'update_team_status') {
        // AJAX Handler for Team Management
        header('Content-Type: application/json');
        $regId = intval($_POST['registration_id'] ?? 0);
        $statusAction = $_POST['status_action'] ?? ''; // 'confirm' or 'decline'
        $tournamentId = intval($_POST['tournament_id'] ?? 0);

        try {
            if ($statusAction === 'confirm') {
                $regStmt = $pdo->prepare("SELECT tr.user_id, tr.team_name, t.name as tournament_name, t.entry_fee FROM tournament_registrations tr JOIN tournaments t ON tr.tournament_id = t.id WHERE tr.id = ?");
                $regStmt->execute([$regId]);
                $regData = $regStmt->fetch();

                $stmt = $pdo->prepare("UPDATE tournament_registrations SET payment_status = 'approved' WHERE id = ?");
                $stmt->execute([$regId]);
                
                if ($regData) createNotification($regData['user_id'], "Your team '{$regData['team_name']}' for '{$regData['tournament_name']}' is approved! Please complete payment.");
                echo json_encode(['success' => true, 'message' => 'Team approved. Waiting for payment.']);
            } elseif ($statusAction === 'decline') {
                $stmt = $pdo->prepare("DELETE FROM tournament_registrations WHERE id = ?");
                $stmt->execute([$regId]);
                // Decrement count
                $stmt = $pdo->prepare("UPDATE tournaments SET registered_teams = GREATEST(0, registered_teams - 1) WHERE id = ?");
                $stmt->execute([$tournamentId]);
                echo json_encode(['success' => true, 'message' => 'Team registration declined.']);
            }
        } catch (Exception $e) { echo json_encode(['success' => false, 'message' => 'Error.']); }
        exit;
    }
}

$view = isset($_GET['view']) ? $_GET['view'] : 'all';

if ($view === 'my') {
    // Fetch my registrations
    $registrations = getUserRegistrations($_SESSION['user_id']);
} elseif ($view === 'registrations') {
    // Fetch all registrations
    $stmt = $pdo->query("
        SELECT tr.*, u.name as user_name, t.name as tournament_name
        FROM tournament_registrations tr
        JOIN users u ON tr.user_id = u.id
        JOIN tournaments t ON tr.tournament_id = t.id
        ORDER BY tr.created_at DESC
    ");
    $allRegistrationsList = $stmt->fetchAll();
} else {
    // Fetch tournaments
    $tournaments = $pdo->query("SELECT * FROM tournaments ORDER BY start_date DESC")->fetchAll();
}

// Fetch all registrations for modal
$stmt = $pdo->query("
    SELECT tr.*, u.name as user_name, u.email, u.phone 
    FROM tournament_registrations tr
    JOIN users u ON tr.user_id = u.id
");
$allRegistrations = $stmt->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | TurfEase Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="logo">Turf<span class="text-primary">Ease</span></a>
                <span class="admin-badge">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    Dashboard
                </a>
                <a href="turfs.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Turfs
                </a>
                <a href="bookings.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Bookings
                </a>
                <a href="orders.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Orders
                </a>
                <a href="tournaments.php" class="nav-item active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                    Tournaments
                </a>
                <a href="equipment.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Equipment
                </a>
                <a href="users.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    Users
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../index.php" class="nav-item" target="_blank">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                    View Live Site
                </a>
                <a href="../logout.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h1 style="margin: 0;">Manage Tournaments</h1>
                    <p style="color: var(--foreground-muted); margin-top: 0.25rem;">Organize and manage events</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <?php $notifications = getUnreadNotifications($_SESSION['user_id']); ?>
                    <div class="notification-wrapper">
                        <button class="notification-btn" onclick="toggleNotifications()">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <?php if (count($notifications) > 0): ?>
                                <span class="notification-badge"><?php echo count($notifications); ?></span>
                            <?php endif; ?>
                        </button>
                        <div class="dropdown-menu notification-menu" id="notificationMenu" style="top: 100%; right: 0;">
                            <div class="notification-header">
                                <span>Notifications</span>
                                <?php if (count($notifications) > 0): ?>
                                <a href="?clear_notifications=true" class="notification-clear">Mark all read</a>
                                <?php endif; ?>
                            </div>
                            <?php if (empty($notifications)): ?>
                                <div class="notification-item empty">No new notifications</div>
                            <?php else: ?>
                                <?php foreach ($notifications as $notif): ?>
                                    <div class="notification-item">
                                        <p><?php echo sanitize($notif['message']); ?></p>
                                        <small><?php echo formatDate($notif['created_at']); ?></small>
                                        <?php if (strpos($notif['message'], 'registration request') !== false): ?>
                                        <a href="?view=registrations" class="btn btn-sm btn-primary" style="margin-top: 0.5rem; width: 100%; text-align: center; display: block; font-size: 0.75rem; padding: 0.4rem;">View Requests</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 600;"><?php echo sanitize($_SESSION['user_name']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--foreground-muted);">Administrator</div>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('addModal')">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-right: 0.5rem;"><path d="M12 5v14M5 12h14"/></svg>
                        Add Tournament
                    </button>
                </div>
            </header>
            
            <div class="admin-content">
                <?php if ($flash): ?><div class="alert alert-<?php echo $flash['type']; ?>"><?php echo sanitize($flash['message']); ?></div><?php endif; ?>
                
                <div class="admin-tabs">
                    <a href="tournaments.php?view=all" class="admin-tab <?php echo $view === 'all' ? 'active' : ''; ?>">Manage Tournaments</a>
                    <a href="tournaments.php?view=registrations" class="admin-tab <?php echo $view === 'registrations' ? 'active' : ''; ?>">All Registrations</a>
                    <a href="tourname
                <div class="admin-card">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <?php if ($view === 'all'): ?>
                                <tr>
                                    <th>Date</th>
                                    <th>Teams</th>
                                    <th>Entry/Prize</th>
                                    <th>Actions</th>
                                </tr>
                                <?php elseif ($view === 'registrations'): ?>
                                <tr>
                                    <th>Tournament</th>
                                    <th>Team Name</th>
                                    <th>Captain</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                                <?php else: /* my */ ?>
                                <tr>
                                    <th>Tournament</th>
                                    <th>Team Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                                <?php endif; ?>
                            </thead>
                            <tbody>
                                <?php if ($view === 'all'): ?>
                                <?php foreach ($tournaments as $t): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;"><?php echo sanitize($t['name']); ?></div>
                                        <small class="text-muted"><?php echo sanitize($t['location']); ?></small>
                                    </td>
                                    <td><span class="sport-badge" style="position: static;"><?php echo ucfirst($t['sport_type']); ?></span></td>
                                    <td>
                                        <div><?php echo formatDate($t['start_date']); ?></div>
                                        <small class="text-muted">to <?php echo formatDate($t['end_date']); ?></small>
                                    </td>
                                    <td><?php echo $t['registered_teams']; ?> / <?php echo $t['max_teams']; ?></td>
                                    <td>
                                        <div>Entry: <?php echo formatCurrency($t['entry_fee']); ?></div>
                                        <small class="text-primary">Prize: <?php echo formatCurrency($t['prize_pool']); ?></small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn" onclick="editTournament(<?php echo htmlspecialchars(json_encode($t)); ?>)">Edit</button>
                                            <button class="action-btn" onclick="viewTeams(<?php echo $t['id']; ?>, '<?php echo sanitize($t['name']); ?>')">Teams</button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this tournament?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                                <button type="submit" class="action-btn delete">Del</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php elseif ($view === 'registrations'): ?>
                                    <?php if (empty($allRegistrationsList)): ?>
                                    <tr><td colspan="4" style="text-align: center; padding: 2rem;">No registrations found</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($allRegistrationsList as $reg): ?>
                                        <tr>
                                            <td><?php echo sanitize($reg['tournament_name']); ?></td>
                                            <td><?php echo sanitize($reg['team_name']); ?></td>
                                            <td><?php echo sanitize($reg['user_name']); ?></td>
                                            <td><span class="booking-status status-<?php echo $reg['payment_status'] === 'paid' ? 'confirmed' : ($reg['payment_status'] === 'approved' ? 'approved' : 'pending'); ?>"><?php echo ucfirst($reg['payment_status']); ?></span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($reg['payment_status'] === 'pending'): ?>
                                                    <button class="action-btn confirm" onclick="updateTeamStatus(<?php echo $reg['id']; ?>, 'confirm', <?php echo $reg['tournament_id']; ?>)" title="Approve">
                                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                                    </button>
                                                    <?php endif; ?>
                                                    <button class="action-btn delete" onclick="updateTeamStatus(<?php echo $reg['id']; ?>, 'decline', <?php echo $reg['tournament_id']; ?>)" title="Decline">
                                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                <?php else: /* my */ ?>
                                    <?php if (empty($registrations)): ?>
                                    <tr><td colspan="4" style="text-align: center; padding: 2rem;">No registrations found</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($registrations as $reg): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight: 500;"><?php echo sanitize($reg['tournament_name']); ?></div>
                                                <small class="text-muted"><?php echo sanitize($reg['location']); ?></small>
                                            </td>
                                            <td><?php echo sanitize($reg['team_name']); ?></td>
                                            <td><?php echo formatDate($reg['start_date']); ?></td>
                                            <td><span class="booking-status status-<?php echo $reg['payment_status'] === 'paid' ? 'confirmed' : ($reg['payment_status'] === 'approved' ? 'approved' : 'pending'); ?>"><?php echo ucfirst($reg['payment_status']); ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Modal -->
    <div class="modal-overlay" id="addModal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modalTitle">Add Tournament</h2>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST" class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="itemId">
                
                <div class="form-group">
                    <label>Tournament Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Sport</label>
                        <select id="sport_type" name="sport_type" required>
                            <option value="football">Football</option>
                            <option value="cricket">Cricket</option>
                            <option value="badminton">Badminton</option>
                            <option value="golf">Golf</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" id="location" name="location" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Entry Fee</label>
                        <input type="number" id="entry_fee" name="entry_fee" required>
                    </div>
                    <div class="form-group">
                        <label>Prize Pool</label>
                        <input type="number" id="prize_pool" name="prize_pool" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Max Teams</label>
                    <input type="number" id="max_teams" name="max_teams" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- View Teams Modal -->
    <div class="modal-overlay" id="teamsModal">
        <div class="modal" style="max-width: 800px;">
            <div class="modal-header">
                <h2 id="teamsModalTitle">Registered Teams</h2>
                <button class="modal-close" onclick="closeModal('teamsModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="admin-table" id="teamsTable">
                        <thead>
                            <tr>
                                <th>Team Name</th>
                                <th>Captain</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        let registrations = <?php echo json_encode($allRegistrations); ?>;

        function toggleNotifications() {
            const menu = document.getElementById('notificationMenu');
            menu.classList.toggle('active');
        }

        function openModal(id) { 
            const el = document.getElementById(id);
            el.classList.add('active'); 
            el.scrollTop = 0; // Scroll to top
        }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); document.querySelector('#addModal form').reset(); document.getElementById('formAction').value = 'add'; }
        function editTournament(data) {
            document.getElementById('formAction').value = 'edit';
            document.getElementById('modalTitle').textContent = 'Edit Tournament';
            document.getElementById('itemId').value = data.id;
            ['name', 'sport_type', 'location', 'start_date', 'end_date', 'entry_fee', 'prize_pool', 'max_teams', 'description'].forEach(f => {
                if(document.getElementById(f)) document.getElementById(f).value = data[f];
            });
            openModal('addModal');
        }
        
        function viewTeams(tournamentId, tournamentName) {
            document.getElementById('teamsModalTitle').textContent = 'Teams - ' + tournamentName;
            const tbody = document.querySelector('#teamsTable tbody');
            tbody.innerHTML = '';
            
            const teams = registrations.filter(r => r.tournament_id == tournamentId);
            
            if (teams.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 1rem;">No teams registered yet</td></tr>';
            } else {
                teams.forEach(team => {
                    let actions = '';
                    if (team.payment_status === 'pending') {
                        actions += `<button class="action-btn confirm" onclick="updateTeamStatus(${team.id}, 'confirm', ${tournamentId})" title="Approve Registration">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        </button> `;
                    }
                    actions += `<button class="action-btn delete" onclick="updateTeamStatus(${team.id}, 'decline', ${tournamentId})" title="Decline/Remove Team">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>`;

                    tbody.innerHTML += `
                        <tr>
                            <td>${team.team_name}</td>
                            <td>${team.user_name}</td>
                            <td>${team.email}<br><small class="text-muted">${team.phone || ''}</small></td>
                            <td><span class="booking-status status-${team.payment_status === 'paid' ? 'confirmed' : (team.payment_status === 'approved' ? 'approved' : 'pending')}">${team.payment_status}</span></td>
                            <td><div class="action-buttons">${actions}</div></td>
                        </tr>
                    `;
                });
            }
            openModal('teamsModal');
        }

        function updateTeamStatus(regId, action, tournamentId) {
            if (!confirm('Are you sure you want to ' + action + ' this team?')) return;

            const formData = new FormData();
            formData.append('action', 'update_team_status');
            formData.append('registration_id', regId);
            formData.append('status_action', action);
            formData.append('tournament_id', tournamentId);

            fetch('tournaments.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Check if we are in modal or main view
                    const modal = document.getElementById('teamsModal');
                    if (modal.classList.contains('active')) {
                        // Update local data
                        const index = registrations.findIndex(r => r.id == regId);
                        if (index !== -1) {
                            if (action === 'decline') {
                                registrations.splice(index, 1);
                            } else {
                                registrations[index].payment_status = 'approved';
                            }
                            // Re-render table
                            const name = document.getElementById('teamsModalTitle').textContent.replace('Teams - ', '');
                            viewTeams(tournamentId, name);
                        }
                    } else {
                        // Main view
                        window.location.reload();
                    }
                } else {
                    alert(data.message || 'Error updating status');
                }
            });
        }
        
        // Check for auto-open
        if (new URLSearchParams(window.location.search).get('open') === 'add') {
            openModal('addModal');
        }
    </script>
</body>
</html>