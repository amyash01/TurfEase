<?php
$pageTitle = 'Privacy Policy';
require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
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
                <ul style="list-style: disc; padding-left: 1.5rem; color: var(--foreground-muted); margin-bottom: 1rem;">
                    <li style="margin-bottom: 0.5rem;">To process your bookings and payments.</li>
                    <li style="margin-bottom: 0.5rem;">To send you booking confirmations, receipts, and updates.</li>
                    <li style="margin-bottom: 0.5rem;">To improve our website and customer service.</li>
                    <li style="margin-bottom: 0.5rem;">To detect and prevent fraud.</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">3. Data Protection</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We implement a variety of security measures to maintain the safety of your personal information. Your password is hashed, and sensitive data is transmitted via Secure Socket Layer (SSL) technology.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">4. Cookies</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We use cookies to enhance your experience, gather general visitor information, and track visits to our website. You can choose to have your computer warn you each time a cookie is being sent, or you can choose to turn off all cookies.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">5. Third-Party Disclosure</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    We do not sell, trade, or otherwise transfer to outside parties your Personally Identifiable Information unless we provide users with advance notice. This does not include website hosting partners and other parties who assist us in operating our website, conducting our business, or serving our users.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">6. Your Rights</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    You have the right to access, correct, or delete your personal data. You can update your profile information directly through your account dashboard.
                </p>
            </div>

            <div>
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">7. Contact Us</h2>
                <p style="color: var(--foreground-muted);">
                    If there are any questions regarding this privacy policy, you may contact us at <a href="mailto:privacy@turfease.com" class="text-primary">privacy@turfease.com</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>