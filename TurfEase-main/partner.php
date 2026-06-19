<?php
$pageTitle = 'Become a Partner';
require_once 'includes/header.php';
?>

<section class="hero" style="min-height: 60vh;">
    <div class="hero-bg">
        <img src="<?php echo getImageUrl('images/hero-turf.jpg'); ?>" style="opacity: 0.4;">
    </div>
    <div class="container">
        <div class="hero-content" style="max-width: 600px;">
            <a href="index.php" class="back-link">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
            <h1>Grow Your Business with <span class="text-primary">TurfEase</span></h1>
            <p>List your turf on Pune's #1 sports booking platform. Manage bookings, payments, and customers effortlessly.</p>
            <a href="register.php?role=partner" class="btn btn-primary btn-lg">Register as Partner</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Partner with Us?</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="turf-card" style="padding: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Increase Revenue</h3>
                <p class="text-muted">Fill empty slots during off-peak hours with our dynamic pricing and marketing tools.</p>
            </div>
            <div class="turf-card" style="padding: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Easy Management</h3>
                <p class="text-muted">A powerful dashboard to track bookings, payments, and customer reviews in one place.</p>
            </div>
            <div class="turf-card" style="padding: 2rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Verified Customers</h3>
                <p class="text-muted">Get bookings from verified users and reduce no-shows with advance payments.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>