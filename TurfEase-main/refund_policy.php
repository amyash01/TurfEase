<?php
$pageTitle = 'Refund Policy';
require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem;">
    <div class="container">
        <a href="javascript:history.back()" class="back-link">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div class="section-header" style="text-align: left; margin-bottom: 2rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Refund <span class="text-primary">Policy</span></h1>
            <p class="text-muted">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>

        <div class="turf-card" style="padding: 2rem;">
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Cancellation & Refunds</h2>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    At TurfEase, we strive to provide the best sporting experience. We understand that plans can change, and we offer a flexible cancellation policy for our users.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Turf Bookings</h3>
                <ul style="list-style: disc; padding-left: 1.5rem; color: var(--foreground-muted); margin-bottom: 1rem;">
                    <li style="margin-bottom: 0.5rem;"><strong>Pending Bookings:</strong> You can cancel a pending booking at any time before it is confirmed. No charges apply.</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Confirmed Bookings:</strong> Cancellations made 24 hours prior to the slot time are eligible for a full refund.</li>
                    <li style="margin-bottom: 0.5rem;">Cancellations made within 24 hours of the slot time may be subject to a cancellation fee or may not be refundable, depending on the turf operator's policy.</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Gold Members:</strong> Enjoy free cancellation up to 2 hours before the booking time.</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Equipment Orders</h3>
                <ul style="list-style: disc; padding-left: 1.5rem; color: var(--foreground-muted); margin-bottom: 1rem;">
                    <li style="margin-bottom: 0.5rem;"><strong>Buy Orders:</strong> Orders can be cancelled before they are shipped for a full refund. Once shipped, returns are subject to our return policy.</li>
                    <li style="margin-bottom: 0.5rem;"><strong>Rentals:</strong> Rental orders can be cancelled up to 24 hours before the rental start date for a full refund.</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Tournament Registrations</h3>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    Tournament registration fees are generally non-refundable once the schedule is published. Cancellations made before the schedule is announced may be eligible for a refund, subject to a processing fee.
                </p>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Refund Processing</h3>
                <p style="color: var(--foreground-muted); margin-bottom: 1rem;">
                    Approved refunds will be processed within 5-7 business days and credited back to the original payment method.
                </p>
            </div>

            <div>
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Contact Us</h3>
                <p style="color: var(--foreground-muted);">
                    If you have any questions about our Refund Policy, please contact us at <a href="mailto:hello@turfease.com" class="text-primary">hello@turfease.com</a> or call us at +91 74982 97580.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>