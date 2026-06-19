<?php
$pageTitle = 'Terms of Service';
require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="javascript:history.back()" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Terms of <span class="text-primary">Service</span></h1>
            <p class="text-muted">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>

        <div class="turf-card" style="padding: 2rem;">
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">1. Introduction</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    Welcome to TurfEase. By accessing our website and using our services, you agree to be bound by the following terms and conditions. Please read them carefully.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">2. User Accounts</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    To use certain features of the website, you must register for an account. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You agree to provide accurate and complete information during registration.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">3. Booking & Cancellations</h2>
                <ul style="list-style: disc; padding-left: 1.5rem; color: var(--foreground-muted); margin-bottom: 1rem;">
                    <li style="margin-bottom: 0.5rem;">Bookings are subject to availability and confirmation.</li>
                    <li style="margin-bottom: 0.5rem;">Payment must be made in full to confirm a booking.</li>
                    <li style="margin-bottom: 0.5rem;">Cancellations are governed by our <a href="refund_policy.php" class="text-primary">Refund Policy</a>. Please review it for details on refunds and cancellation windows.</li>
                    <li style="margin-bottom: 0.5rem;">TurfEase reserves the right to cancel bookings due to maintenance, weather conditions, or unforeseen circumstances. In such cases, a full refund will be provided.</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">4. Equipment Rentals & Damage Policy</h2>
                <ul style="list-style: disc; padding-left: 1.5rem; color: var(--foreground-muted); margin-bottom: 1rem;">
                    <li style="margin-bottom: 0.5rem;">Equipment rented from TurfEase must be returned in the same condition as it was received.</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Damage Policy:</strong> If any rented equipment is lost, stolen, or damaged beyond normal wear and tear while in your possession, you will be liable to pay the full purchase price ("Buy Price") of the item as listed on our website.</li>
                    <li style="margin-bottom: 0.5rem;">Late returns may incur additional daily rental charges.</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">5. Tournament Participation</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    Teams participating in tournaments must adhere to the specific rules and regulations of that tournament. Disqualification due to misconduct or violation of rules will not result in a refund of the entry fee.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">6. Code of Conduct</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    Users are expected to behave respectfully at all turf facilities. Any form of harassment, violence, or destruction of property at the venue may result in a permanent ban from TurfEase and potential legal action.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">7. Limitation of Liability</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    TurfEase is a booking platform. We are not responsible for any injuries, accidents, or loss of personal belongings that occur at the turf facilities. Users participate in sports activities at their own risk.
                </p>
            </div>

            <div>
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">8. Contact Us</h2>
                <p style="color: var(--foreground-muted);">
                    If you have any questions about these Terms, please contact us at <a href="mailto:hello@turfease.com" class="text-primary">hello@turfease.com</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>