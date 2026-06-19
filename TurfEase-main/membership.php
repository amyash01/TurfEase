<?php
$pageTitle = 'Gold Membership';
require_once 'includes/auth.php';
requireLogin();

// Fetch fresh user data to ensure expiry is up to date (fixes stale session issues)
$user = getUserById($_SESSION['user_id']);
if ($user) {
    $_SESSION['membership_tier'] = $user['membership_tier'] ?? 'standard';
    $_SESSION['membership_expiry'] = $user['membership_expiry'] ?? null;
}
$membershipTier = $_SESSION['membership_tier'];
$membershipExpiry = $_SESSION['membership_expiry'];

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container" style="max-width: 800px; text-align: center;">
        <div style="text-align: left;">
            <a href="dashboard.php" class="back-link">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
        </div>
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">TurfEase <span style="color: #fbbf24;">Gold</span></h1>
        
        <?php if ($membershipTier === 'gold'): ?>
            <p class="text-muted" style="font-size: 1.2rem; margin-bottom: 3rem;">You are enjoying exclusive benefits!</p>
            <div class="turf-card" style="padding: 3rem; border: 2px solid #fbbf24;">
                <h2 style="font-size: 1.5rem; margin-bottom: 2rem;">You are a Gold Member!</h2>
                
                <?php if ($membershipExpiry): ?>
                <div style="margin-bottom: 2rem; padding: 0.5rem 1rem; background: rgba(251, 191, 36, 0.1); border-radius: 50px; display: inline-block; border: 1px solid rgba(251, 191, 36, 0.3);">
                    <span style="color: var(--foreground-muted); font-size: 0.9rem;">Valid until:</span> 
                    <span style="color: #fbbf24; font-weight: 700; margin-left: 0.5rem;"><?php echo formatDate($membershipExpiry); ?></span>
                </div>
                <?php endif; ?>
                
                <ul style="text-align: left; max-width: 400px; margin: 0 auto 2rem; list-style: none;">
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> 10% Off on every booking
                    </li>
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> Priority Support
                    </li>
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> Free Cancellation up to 2 hours before
                    </li>
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> Double Loyalty Points
                    </li>
                </ul>
                 <a href="turfs.php" class="btn btn-primary">Book a Turf</a>
            </div>
        <?php else: ?>
            <p class="text-muted" style="font-size: 1.2rem; margin-bottom: 3rem;">Unlock exclusive benefits and play more for less.</p>
            <div class="turf-card" style="padding: 3rem; border: 2px solid #fbbf24;">
                <div style="font-size: 3rem; font-weight: 800; color: var(--foreground); margin-bottom: 2rem;">
                    ₹499<span style="font-size: 1rem; color: var(--foreground-muted);">/month</span>
                </div>
                
                <ul style="text-align: left; max-width: 400px; margin: 0 auto 2rem; list-style: none;">
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> 10% Off on every booking
                    </li>
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> Priority Support
                    </li>
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> Free Cancellation up to 2 hours before
                    </li>
                    <li style="margin-bottom: 1rem; display: flex; gap: 1rem;">
                        <span style="color: #fbbf24;">✓</span> Double Loyalty Points
                    </li>
                </ul>
                
                <form action="membership_payment.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <button type="submit" class="btn btn-primary btn-lg" style="background: #fbbf24; color: #000;">Join Gold Now</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>