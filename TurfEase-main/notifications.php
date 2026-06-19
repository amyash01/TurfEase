<?php
$pageTitle = 'Notifications';
require_once 'includes/auth.php';
requireLogin();

$pdo = getDBConnection();

// Mark all as read when visiting this page
markNotificationsRead($_SESSION['user_id']);

// Fetch all notifications
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container" style="max-width: 800px;">
        <a href="dashboard.php" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        
        <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
            <h1 style="font-size: 2rem;">Your <span class="text-primary">Notifications</span></h1>
        </div>

        <div class="turf-card">
            <?php if (empty($notifications)): ?>
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <h3>No notifications</h3>
                    <p>You're all caught up!</p>
                </div>
            <?php else: ?>
                <?php foreach ($notifications as $notif): ?>
                <div style="padding: 1.5rem; border-bottom: 1px solid var(--border); display: flex; gap: 1rem; align-items: start;">
                    <div style="width: 10px; height: 10px; background: <?php echo $notif['is_read'] ? 'transparent' : 'var(--primary)'; ?>; border-radius: 50%; margin-top: 6px;"></div>
                    <div>
                        <p style="margin-bottom: 0.5rem; font-size: 1rem;"><?php echo sanitize($notif['message']); ?></p>
                        <small class="text-muted"><?php echo formatDate($notif['created_at']) . ' at ' . formatTime($notif['created_at']); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>