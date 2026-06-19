<?php
$pageTitle = 'Admin Dashboard';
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

// Get stats
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$totalUsers = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM turfs");
$totalTurfs = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM bookings");
$totalBookings = $stmt->fetchColumn();

// Calculate Total Revenue (Bookings + Equipment + Tournaments)
$stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status IN ('confirmed', 'completed')");
$bookingRevenue = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM equipment_orders WHERE status IN ('confirmed', 'shipped', 'delivered')");
$orderRevenue = $stmt->fetchColumn();

$stmt = $pdo->query("
    SELECT COALESCE(SUM(t.entry_fee), 0) 
    FROM tournament_registrations tr 
    JOIN tournaments t ON tr.tournament_id = t.id 
    WHERE tr.payment_status = 'paid'
");
$tournamentRevenue = $stmt->fetchColumn();

$totalRevenue = $bookingRevenue + $orderRevenue + $tournamentRevenue;

$stmt = $pdo->query("SELECT COUNT(*) FROM equipment_orders");
$totalOrders = $stmt->fetchColumn();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | TurfEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
                <a href="index.php" class="nav-item active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                    </svg>
                    Dashboard
                </a>
                <a href="turfs.php" class="nav-item">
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
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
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
                    <h1 style="margin: 0;">Dashboard</h1>
                    <p style="color: var(--foreground-muted); margin-top: 0.25rem;">Overview of your facility</p>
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
                                        <a href="tournaments.php?view=registrations" class="btn btn-sm btn-primary" style="margin-top: 0.5rem; width: 100%; text-align: center; display: block; font-size: 0.75rem; padding: 0.4rem;">View Requests</a>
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
                    <div style="display: flex; gap: 0.75rem;">
                        <a href="turfs.php?open=add" class="btn btn-primary btn-sm" style="display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                            Add Turf
                        </a>
                        <a href="tournaments.php?open=add" class="btn btn-outline btn-sm" style="display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                            Add Tournament
                        </a>
                    </div>
                </div>
            </header>
            
            <div class="admin-content">
                <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>" style="margin-bottom: 1.5rem;">
                    <?php echo sanitize($flash['message']); ?>
                </div>
                <?php endif; ?>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(57, 255, 20, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="var(--primary)" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value"><?php echo number_format($totalUsers); ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value"><?php echo number_format($totalTurfs); ?></div>
                            <div class="stat-label">Total Turfs</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(168, 85, 247, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="#a855f7" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value"><?php echo number_format($totalBookings); ?></div>
                            <div class="stat-label">Total Bookings</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value"><?php echo number_format($totalOrders); ?></div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1);">
                            <svg width="24" height="24" fill="none" stroke="#22c55e" stroke-width="2" viewBox="0 0 24 24">
                                <line x1="12" y1="1" x2="12" y2="23"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value"><?php echo formatCurrency($totalRevenue); ?></div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div style="margin-bottom: 2rem;">
                    <h2 style="font-size: 1.25rem; margin-bottom: 1rem;">Quick Actions</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                        <a href="turfs.php?open=add" class="admin-card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit; transition: transform 0.2s;">
                            <div style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                            </div>
                            <div>
                                <div style="font-weight: 600;">Add New Turf</div>
                                <div style="font-size: 0.8rem; color: var(--foreground-muted);">Create a new facility</div>
                            </div>
                        </a>
                        <a href="tournaments.php?open=add" class="admin-card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit; transition: transform 0.2s;">
                            <div style="width: 40px; height: 40px; background: rgba(168, 85, 247, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #a855f7;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                            </div>
                            <div>
                                <div style="font-weight: 600;">New Tournament</div>
                                <div style="font-size: 0.8rem; color: var(--foreground-muted);">Host an event</div>
                            </div>
                        </a>
                        <a href="equipment.php?open=add" class="admin-card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit; transition: transform 0.2s;">
                            <div style="width: 40px; height: 40px; background: rgba(245, 158, 11, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #f59e0b;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            </div>
                            <div>
                                <div style="font-weight: 600;">Add Equipment</div>
                                <div style="font-size: 0.8rem; color: var(--foreground-muted);">Update inventory</div>
                            </div>
                        </a>
                        <a href="../index.php" target="_blank" class="admin-card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit; transition: transform 0.2s;">
                            <div style="width: 40px; height: 40px; background: rgba(34, 197, 94, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #22c55e;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                </svg>
                            </div>
                            <div>
                                <div style="font-weight: 600;">View Live Site</div>
                                <div style="font-size: 0.8rem; color: var(--foreground-muted);">Visit customer website</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        function toggleNotifications() {
            const menu = document.getElementById('notificationMenu');
            menu.classList.toggle('active');
        }
    </script>
    <script src="../js/main.js"></script>
</body>
</html>
