<?php
$pageTitle = 'My Bookings';
require_once 'includes/auth.php';
requireLogin();

// Refresh user data from DB to handle stale sessions after DB updates
$user = getUserById($_SESSION['user_id']);
if ($user) {
    $_SESSION['membership_tier'] = $user['membership_tier'] ?? 'standard';
    $_SESSION['membership_expiry'] = $user['membership_expiry'] ?? null;
    $_SESSION['loyalty_points'] = $user['loyalty_points'] ?? 0;
}

$bookings = getUserBookings($_SESSION['user_id']);
$registrations = getUserRegistrations($_SESSION['user_id']);
$orders = getUserOrders($_SESSION['user_id']);

// Safe access to session variables
$membershipTier = $_SESSION['membership_tier'] ?? 'standard';
$loyaltyPoints = $_SESSION['loyalty_points'] ?? 0;
$membershipExpiry = $_SESSION['membership_expiry'] ?? null;

require_once 'includes/header.php';
?>

<section class="dashboard-header">
    <div class="container">
        <h1>Welcome back, <?php echo sanitize($_SESSION['user_name']); ?>!</h1>
        <div style="display: flex; gap: 2rem; margin-top: 1rem;">
            <div style="background: rgba(255, 255, 255, 0.1); padding: 0.5rem 1rem; border-radius: var(--radius-sm); display: flex; flex-direction: column; gap: 0.25rem;">
                <span style="color: var(--foreground-muted); font-size: 0.875rem;">Membership</span>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div style="font-weight: 700; color: <?php echo ($membershipTier === 'gold') ? '#fbbf24' : 'var(--foreground)'; ?>; text-transform: uppercase;"><?php echo ucfirst($membershipTier); ?></div>
                    <?php if ($membershipTier === 'gold' && $membershipExpiry): ?>
                        <span style="font-size: 0.75rem; color: var(--foreground-muted);">Exp: <?php echo formatDate($membershipExpiry); ?></span>
                    <?php endif; ?>
                    <?php if ($membershipTier !== 'gold'): ?>
                    <a href="membership.php" style="background: linear-gradient(135deg, #fbbf24, #d97706); color: #000; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 2px 8px rgba(251, 191, 36, 0.3);">Upgrade 👑</a>
                    <?php endif; ?>
                </div>
            </div>
            <div style="background: rgba(255, 255, 255, 0.1); padding: 0.5rem 1rem; border-radius: var(--radius-sm);">
                <span style="color: var(--foreground-muted); font-size: 0.875rem;">Loyalty Points</span>
                <div style="font-weight: 700; color: var(--primary);"><?php echo $loyaltyPoints; ?> pts</div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <div class="dashboard-tabs">
            <button class="dashboard-tab active" data-tab="bookings">My Bookings</button>
            <button class="dashboard-tab" data-tab="tournaments">Tournaments</button>
            <button class="dashboard-tab" data-tab="orders">Orders</button>
        </div>
        
        <!-- Bookings Panel -->
        <div id="bookings" class="dashboard-panel">
            <?php if (empty($bookings)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <h3>No bookings yet</h3>
                <p>Start by booking your first turf</p>
                <a href="turfs.php" class="btn btn-primary">Browse Turfs</a>
            </div>
            <?php else: ?>
                <?php foreach ($bookings as $booking): ?>
                <div class="booking-card">
                    <div class="booking-image">
                        <img src="<?php echo sanitize(getImageUrl($booking['image_url'])); ?>" alt="<?php echo sanitize($booking['turf_name']); ?>">
                    </div>
                    <div class="booking-info">
                        <h3><?php echo sanitize($booking['turf_name']); ?></h3>
                        <div class="booking-details">
                            <span>
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <?php echo formatDate($booking['booking_date']); ?>
                            </span>
                            <span>
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <?php echo formatTime($booking['start_time']); ?> - <?php echo formatTime($booking['end_time']); ?>
                            </span>
                            <span>
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <?php echo sanitize($booking['location']); ?>
                            </span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span class="booking-status status-<?php echo $booking['status']; ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                        <div style="margin-top: 0.5rem; font-size: 1.25rem; font-weight: 700; color: var(--primary);">
                            <?php echo formatCurrency($booking['total_amount']); ?>
                        </div>
                        <?php if ($booking['status'] === 'completed'): ?>
                        <a href="submit_review.php?booking_id=<?php echo $booking['id']; ?>&turf_id=<?php echo $booking['turf_id']; ?>" class="btn btn-outline btn-sm" style="margin-top: 0.5rem;">
                            Write Review
                        </a>
                        <?php endif; ?>
                        <?php if ($booking['payment_status'] === 'paid' || $booking['status'] === 'confirmed' || $booking['status'] === 'completed'): ?>
                        <a href="receipt.php?type=booking&id=<?php echo $booking['id']; ?>" class="btn btn-sm" style="margin-top: 0.5rem; background: rgba(255,255,255,0.1); color: var(--foreground);">View Receipt</a>
                        <?php endif; ?>
                        <?php if ($booking['status'] !== 'cancelled' && $booking['status'] !== 'completed'): ?>
                        <a href="cancel.php?type=booking&id=<?php echo $booking['id']; ?>" class="btn btn-sm" style="margin-top: 0.5rem; background: rgba(239, 68, 68, 0.1); color: var(--error); border: 1px solid var(--error);">Cancel</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Tournaments Panel -->
        <div id="tournaments" class="dashboard-panel" style="display: none;">
            <?php if (empty($registrations)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
                <h3>No tournament registrations</h3>
                <p>Join a tournament and compete with the best</p>
                <a href="index.php#tournaments" class="btn btn-primary">View Tournaments</a>
            </div>
            <?php else: ?>
                <?php foreach ($registrations as $reg): 
                    $regStatus = $reg['status'] ?? 'registered';
                ?>
                <div class="booking-card">
                    <div class="booking-info" style="grid-column: 1 / -1;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h3><?php echo sanitize($reg['tournament_name']); ?></h3>
                                <div class="booking-details">
                                    <span>Team: <?php echo sanitize($reg['team_name']); ?></span>
                                    <span><?php echo formatDate($reg['start_date']); ?></span>
                                    <span><?php echo sanitize($reg['location']); ?></span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span class="booking-status status-<?php echo $regStatus === 'cancelled' ? 'cancelled' : ($reg['payment_status'] === 'paid' ? 'confirmed' : ($reg['payment_status'] === 'approved' ? 'approved' : 'pending')); ?>">
                                    <?php echo $regStatus === 'cancelled' ? 'Cancelled' : ucfirst($reg['payment_status']); ?>
                                </span>
                                <?php if ($reg['payment_status'] === 'approved' && $regStatus !== 'cancelled'): ?>
                                <a href="tournament_payment.php?id=<?php echo $reg['id']; ?>" class="btn btn-sm btn-primary btn-pulse" style="margin-top: 0.5rem; display: block; text-align: center; background-color: var(--primary); color: #000; font-weight: 700;">Pay Now</a>
                                <?php endif; ?>
                                <?php if ($reg['payment_status'] === 'paid' && $regStatus !== 'cancelled'): ?>
                                <a href="receipt.php?type=tournament&id=<?php echo $reg['id']; ?>" class="btn btn-sm" style="margin-top: 0.5rem; background: rgba(255,255,255,0.1); color: var(--foreground); display: block;">View Receipt</a>
                                <?php endif; ?>
                                <?php if ($regStatus !== 'cancelled'): ?>
                                <a href="cancel.php?type=tournament&id=<?php echo $reg['id']; ?>" class="btn btn-sm" style="margin-top: 0.5rem; background: rgba(239, 68, 68, 0.1); color: var(--error); border: 1px solid var(--error); display: block;">Cancel</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Orders Panel -->
        <div id="orders" class="dashboard-panel" style="display: none;">
            <?php if (empty($orders)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <h3>No orders yet</h3>
                <p>Browse our gear shop for equipment</p>
                <a href="index.php#shop" class="btn btn-primary">Visit Gear Shop</a>
            </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <div class="booking-card">
                    <div class="booking-image">
                        <img src="<?php echo sanitize(getImageUrl($order['image_url'])); ?>" alt="<?php echo sanitize($order['item_name']); ?>">
                    </div>
                    <div class="booking-info">
                        <h3><?php echo sanitize($order['item_name']); ?> <span style="font-size: 0.8rem; color: var(--foreground-muted);">(x<?php echo $order['quantity']; ?>)</span></h3>
                        <div class="booking-details">
                            <span>Type: <?php echo ucfirst($order['order_type']); ?></span>
                            <?php if ($order['order_type'] === 'rent'): ?>
                            <span>
                                <?php echo formatDate($order['rent_start_date']); ?> to <?php echo formatDate($order['rent_end_date']); ?>
                            </span>
                            <?php else: ?>
                            <span>Ordered on <?php echo formatDate($order['created_at']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span class="booking-status status-<?php echo $order['status'] === 'delivered' ? 'completed' : ($order['status'] === 'cancelled' ? 'cancelled' : ($order['status'] === 'confirmed' || $order['status'] === 'shipped' ? 'confirmed' : 'pending')); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                        <div style="margin-top: 0.5rem; font-size: 1.25rem; font-weight: 700; color: var(--primary);">
                            <?php echo formatCurrency($order['total_amount']); ?>
                        </div>
                        <a href="receipt.php?type=order&id=<?php echo $order['id']; ?>" class="btn btn-sm" style="margin-top: 0.5rem; background: rgba(255,255,255,0.1); color: var(--foreground);">View Receipt</a>
                        <?php if ($order['status'] !== 'cancelled' && $order['status'] !== 'delivered' && $order['status'] !== 'returned'): ?>
                        <a href="cancel.php?type=order&id=<?php echo $order['id']; ?>" class="btn btn-sm" style="margin-top: 0.5rem; background: rgba(239, 68, 68, 0.1); color: var(--error); border: 1px solid var(--error);">Cancel</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
