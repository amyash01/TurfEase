<?php
$pageTitle = 'Privacy Policy';
require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="javascript:history.back()" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Privacy <span class="text-primary">Policy</span></h1>
            <p class="text-muted">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>

        <div class="turf-card" style="padding: 2rem;">
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">1. Information We Collect</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We collect information you provide directly to us, such as when you create an account, book a turf, or contact us. This may include your name, email address, phone number, and payment information.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">2. How We Use Your Information</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We use the information we collect to provide, maintain, and improve our services, to process your transactions, and to communicate with you about your bookings and account.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">3. Information Sharing</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We do not share your personal information with third parties except as described in this policy or with your consent. We may share information with turf operators to facilitate your bookings.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">4. Security</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We take reasonable measures to help protect information about you from loss, theft, misuse and unauthorized access, disclosure, alteration and destruction.
                </p>
            </div>

            <div>
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">5. Contact Us</h2>
                <p style="color: var(--foreground-muted);">
                    If you have any questions about this Privacy Policy, please contact us at <a href="mailto:hello@turfease.com" class="text-primary">hello@turfease.com</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>