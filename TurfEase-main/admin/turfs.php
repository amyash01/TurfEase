<?php
$pageTitle = 'Manage Turfs';
require_once '../includes/auth.php';
requirePartnerOrAdmin();

$pdo = getDBConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $location = sanitize($_POST['location'] ?? '');
        $sportType = sanitize($_POST['sport_type'] ?? '');
        $pricePerHour = floatval($_POST['price_per_hour'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $imageUrl = sanitize($_POST['image_url'] ?? '');
        $amenities = json_encode(array_filter(array_map('trim', explode(',', $_POST['amenities'] ?? ''))));
        
        if (empty($name) || empty($location) || empty($sportType) || $pricePerHour <= 0) {
            setFlash('error', 'Please fill in all required fields.');
            redirect('admin/turfs.php');
        } else {
            if ($action === 'add') {
                $stmt = $pdo->prepare("
                    INSERT INTO turfs (name, location, sport_type, price_per_hour, description, image_url, amenities)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                // Note: For partners, we should ideally set owner_id here. Assuming admin for now or simple partner logic.
                $stmt->execute([$name, $location, $sportType, $pricePerHour, $description, $imageUrl, $amenities]);
                
                if ($_SESSION['role'] === 'partner') {
                    $turfId = $pdo->lastInsertId();
                    $pdo->prepare("UPDATE turfs SET owner_id = ? WHERE id = ?")->execute([$_SESSION['user_id'], $turfId]);
                }
                
                setFlash('success', 'Turf added successfully.');
            } else {
                $stmt = $pdo->prepare("
                    UPDATE turfs SET name = ?, location = ?, sport_type = ?, price_per_hour = ?, description = ?, image_url = ?, amenities = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $location, $sportType, $pricePerHour, $description, $imageUrl, $amenities, $id]);
                setFlash('success', 'Turf updated successfully.');
            }
            redirect('admin/turfs.php');
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM turfs WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Turf deleted successfully.');
        redirect('admin/turfs.php');
    } elseif ($action === 'toggle') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE turfs SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Turf status updated.');
        redirect('admin/turfs.php');
    }
}

// Fetch turfs
if ($_SESSION['role'] === 'partner') {
    $stmt = $pdo->prepare("SELECT * FROM turfs WHERE owner_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $turfs = $stmt->fetchAll();
} else {
    $turfs = $pdo->query("SELECT * FROM turfs ORDER BY created_at DESC")->fetchAll();
}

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
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    Dashboard
                </a>
                <a href="turfs.php" class="nav-item active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Turfs
                </a>
                <a href="bookings.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    Bookings
                </a>
                <a href="orders.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    Orders
                </a>
                <a href="tournaments.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                    Tournaments
                </a>
                <a href="equipment.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    Equipment
                </a>
                <a href="users.php" class="nav-item">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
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
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h1 style="margin: 0;">Manage Turfs</h1>
                    <p style="color: var(--foreground-muted); margin-top: 0.25rem;">Add and edit your turf facilities</p>
                </div>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="text-align: right;">
                        <div style="font-weight: 600;"><?php echo sanitize($_SESSION['user_name']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--foreground-muted);">Administrator</div>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('addModal')">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-right: 0.5rem;"><path d="M12 5v14M5 12h14"/></svg>
                        Add New Turf
                    </button>
                </div>
            </header>
            
            <div class="admin-content">
                <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>" style="margin-bottom: 1.5rem;"><?php echo sanitize($flash['message']); ?></div>
                <?php endif; ?>
                
                <div class="admin-card">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Turf</th>
                                    <th>Location</th>
                                    <th>Sport</th>
                                    <th>Price/hr</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($turfs as $turf): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <img src="<?php echo sanitize(getImageUrl($turf['image_url'])); ?>" 
                                                 alt="" 
                                                 style="width: 48px; height: 48px; border-radius: var(--radius-sm); object-fit: cover;">
                                            <span><?php echo sanitize($turf['name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo sanitize($turf['location']); ?></td>
                                    <td><span class="sport-badge" style="position: static;"><?php echo ucfirst(sanitize($turf['sport_type'])); ?></span></td>
                                    <td><?php echo formatCurrency($turf['price_per_hour']); ?></td>
                                    <td><?php echo number_format($turf['rating'], 1); ?> (<?php echo $turf['total_reviews']; ?>)</td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?php echo $turf['id']; ?>">
                                            <button type="submit" class="btn btn-sm <?php echo $turf['is_active'] ? 'btn-primary' : 'btn-outline'; ?>">
                                                <?php echo $turf['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn" onclick="editTurf(<?php echo htmlspecialchars(json_encode($turf)); ?>)">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                            </button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this turf?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $turf['id']; ?>">
                                                <button type="submit" class="action-btn delete">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <polyline points="3 6 5 6 21 6"/>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div class="modal-overlay" id="addModal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Turf</h2>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST" class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="turfId">
                
                <div class="form-group">
                    <label for="name">Turf Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" required placeholder="e.g., Koregaon Park, Pune">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="sport_type">Sport Type *</label>
                        <select id="sport_type" name="sport_type" required>
                            <option value="">Select Sport</option>
                            <option value="football">Football</option>
                            <option value="cricket">Cricket</option>
                            <option value="badminton">Badminton</option>
                            <option value="multi">Multi-Sport</option>
                            <option value="golf">Golf</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="price_per_hour">Price per Hour (₹) *</label>
                        <input type="number" id="price_per_hour" name="price_per_hour" required min="0" step="50">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" style="width: 100%; padding: 0.875rem; background: var(--input); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--foreground); resize: vertical;"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="text" id="image_url" name="image_url" placeholder="images/turf-example.jpg">
                </div>
                
                <div class="form-group">
                    <label for="amenities">Amenities (comma-separated)</label>
                    <input type="text" id="amenities" name="amenities" placeholder="Floodlights, Parking, Changing Room">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Turf</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openModal(id) {
            document.getElementById(id).classList.add('active');
        }
        
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            // Reset form
            document.getElementById('formAction').value = 'add';
            document.getElementById('modalTitle').textContent = 'Add New Turf';
            document.querySelector('#addModal form').reset();
        }
        
        function editTurf(turf) {
            document.getElementById('formAction').value = 'edit';
            document.getElementById('modalTitle').textContent = 'Edit Turf';
            document.getElementById('turfId').value = turf.id;
            document.getElementById('name').value = turf.name;
            document.getElementById('location').value = turf.location;
            document.getElementById('sport_type').value = turf.sport_type;
            document.getElementById('price_per_hour').value = turf.price_per_hour;
            document.getElementById('description').value = turf.description || '';
            document.getElementById('image_url').value = turf.image_url || '';
            
            let amenities = [];
            try {
                amenities = JSON.parse(turf.amenities || '[]');
                if (!Array.isArray(amenities)) amenities = [];
            } catch (e) {
                amenities = [];
            }
            document.getElementById('amenities').value = amenities.join(', ');
            
            openModal('addModal');
        }
        
        // Check for auto-open
        if (new URLSearchParams(window.location.search).get('open') === 'add') {
            openModal('addModal');
        }
    </script>
</body>
</html>
