<?php
$pageTitle = 'Manage Orders';
require_once '../includes/auth.php';
requireAdmin();

$pdo = getDBConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $orderId = intval($_POST['order_id']);
        $status = sanitize($_POST['status']);
        
        $stmt = $pdo->prepare("UPDATE equipment_orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $orderId]);
        
        setFlash('success', 'Order status updated.');
        $redirectUrl = $_SERVER['HTTP_REFERER'] ?? 'orders.php';
        header("Location: " . $redirectUrl);
        exit();
    }
}

$view = isset($_GET['view']) && $_GET['view'] === 'my' ? 'my' : 'all';

// Fetch orders
if ($view === 'my') {
    $stmt = $pdo->prepare("
        SELECT eo.*, u.name as user_name, u.email as user_email, u.phone as user_phone, e.name as item_name, e.image_url
        FROM equipment_orders eo
        JOIN users u ON eo.user_id = u.id
        JOIN equipment e ON eo.equipment_id = e.id
        WHERE eo.user_id = ?
        ORDER BY eo.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
} else {
    $stmt = $pdo->query("
        SELECT eo.*, u.name as user_name, u.email as user_email, u.phone as user_phone, e.name as item_name, e.image_url
        FROM equipment_orders eo
        JOIN users u ON eo.user_id = u.id
        JOIN equipment e ON eo.equipment_id = e.id
        ORDER BY eo.created_at DESC
    ");
}
$orders = $stmt->fetchAll();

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
                <a href="orders.php" class="nav-item active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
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
                <h1>Manage Orders</h1>
            </header>
            
            <div class="admin-content">
                <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>" style="margin-bottom: 1.5rem;">
                    <?php echo sanitize($flash['message']); ?>
                </div>
                <?php endif; ?>
                
                <div class="admin-tabs">
                    <a href="orders.php?view=all" class="admin-tab <?php echo $view === 'all' ? 'active' : ''; ?>">All Orders</a>
                    <a href="orders.php?view=my" class="admin-tab <?php echo $view === 'my' ? 'active' : ''; ?>">My Orders</a>
                </div>
                
                <div class="admin-card">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User Details</th>
                                    <th>Item</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 2rem;">No orders yet</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td>
                                            <div style="font-weight: 500;"><?php echo sanitize($order['user_name']); ?></div>
                                            <div class="text-muted" style="font-size: 0.8rem;"><?php echo sanitize($order['user_email']); ?></div>
                                            <div class="text-muted" style="font-size: 0.8rem;"><?php echo sanitize($order['user_phone']); ?></div>
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                                <img src="<?php echo sanitize(getImageUrl($order['image_url'])); ?>" alt="" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                                <span><?php echo sanitize($order['item_name']); ?> (x<?php echo $order['quantity']; ?>)</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="text-transform: uppercase; font-size: 0.75rem; font-weight: 600;"><?php echo $order['order_type']; ?></span>
                                        </td>
                                        <td><?php echo formatCurrency($order['total_amount']); ?></td>
                                        <td>
                                            <span class="booking-status status-<?php echo $order['status'] === 'delivered' ? 'completed' : ($order['status'] === 'cancelled' ? 'cancelled' : ($order['status'] === 'confirmed' || $order['status'] === 'shipped' ? 'confirmed' : 'pending')); ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="status" onchange="this.form.submit()" style="padding: 0.5rem; background: var(--input); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--foreground); font-size: 0.75rem;">
                                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                    <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>