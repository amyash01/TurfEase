<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
$flash = getFlash();

// Handle clear notifications
if (isset($_GET['clear_notifications']) && isLoggedIn()) {
    markNotificationsRead($_SESSION['user_id']);
    
    $params = $_GET;
    unset($params['clear_notifications']);
    $queryString = http_build_query($params);
    
    $redirectUrl = strtok($_SERVER["REQUEST_URI"], '?');
    if (!empty($queryString)) $redirectUrl .= '?' . $queryString;
    
    header("Location: " . $redirectUrl);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book cricket, football, and badminton turfs across Pune. Join tournaments, rent or buy sports equipment.">
    <meta name="theme-color" content="#39FF14">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>TurfEase - Book Sports Turfs in Pune</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                Turf<span class="text-primary">Ease</span>
            </a>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php#turfs">Turfs</a></li>
                <li><a href="index.php#tournaments">Tournaments</a></li>
                <li><a href="index.php#shop">Gear Shop</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
            
            <div class="nav-auth" id="navAuth">
                <?php if (isLoggedIn()): ?>
                    <?php $notifications = getUnreadNotifications($_SESSION['user_id']); ?>
                    <div class="notification-wrapper">
                        <button class="notification-btn" id="notificationBtn" onclick="toggleNotifications()">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <?php if (count($notifications) > 0): ?>
                                <span class="notification-badge"><?php echo count($notifications); ?></span>
                            <?php endif; ?>
                        </button>
                        <div class="dropdown-menu notification-menu" id="notificationMenu">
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
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <div style="padding: 0.5rem; text-align: center; border-top: 1px solid var(--border);">
                                <a href="notifications.php" style="font-size: 0.75rem; color: var(--primary);">View All Notifications</a>
                            </div>
                        </div>
                    </div>

                    <div class="user-dropdown">
                        <button class="user-btn" id="userBtn">
                            <span class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></span>
                            <span class="user-name"><?php echo sanitize($_SESSION['user_name']); ?></span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 9l6 6 6-6"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu" id="userDropdown">
                            <a href="dashboard.php">My Bookings</a>
                            <a href="profile.php">Profile</a>
                            <a href="membership.php">Membership</a>
                            <?php if (isAdmin()): ?>
                                <a href="admin/index.php">Admin Panel</a>
                            <?php endif; ?>
                            <hr>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <?php if ($flash): ?>
    <div class="flash-message flash-<?php echo $flash['type']; ?>" id="flashMessage">
        <?php echo sanitize($flash['message']); ?>
        <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
    <?php endif; ?>
    
    <main>

<script>
function toggleNotifications() {
    const menu = document.getElementById('notificationMenu');
    menu.classList.toggle('active');
    // Close user dropdown if open
    document.getElementById('userDropdown').classList.remove('active');
}
</script>
