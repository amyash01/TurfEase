<?php
$pageTitle = 'Secure Payment';
require_once 'includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('turfs.php');
}

$turfId = intval($_POST['turf_id'] ?? 0);
$slotIds = isset($_POST['slot_ids']) && is_array($_POST['slot_ids']) ? $_POST['slot_ids'] : [];
$bookingDate = sanitize($_POST['booking_date'] ?? '');
$csrfToken = $_POST['csrf_token'] ?? '';

if (empty($slotIds)) {
    setFlash('error', 'No slots selected.');
    redirect("book.php?turf=$turfId&date=$bookingDate");
}

$turf = getTurfById($turfId);
$totalAmount = 0;
$originalAmount = 0;

// Recalculate total on server side for security
$pdo = getDBConnection();
foreach ($slotIds as $sid) {
    $stmt = $pdo->prepare("SELECT start_time FROM time_slots WHERE id = ?");
    $stmt->execute([$sid]);
    $slot = $stmt->fetch();
    if ($slot) {
        $pricing = calculateDynamicPrice($turf['price_per_hour'], $bookingDate, $slot['start_time'], $_SESSION['membership_tier'] ?? 'standard');
        $totalAmount += $pricing['total'];
        
        // Calculate original price for comparison if user is gold
        if (($_SESSION['membership_tier'] ?? 'standard') === 'gold') {
            $stdPricing = calculateDynamicPrice($turf['price_per_hour'], $bookingDate, $slot['start_time'], 'standard');
            $originalAmount += $stdPricing['total'];
        }
    }
}

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem; min-height: 80vh;">
    <div class="container" style="max-width: 500px;">
        <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; text-align: center;">
            <div style="margin-bottom: 2rem;">
                <svg width="64" height="64" fill="none" stroke="var(--primary)" stroke-width="1.5" viewBox="0 0 24 24" style="margin: 0 auto;">
                    <rect x="2" y="5" width="20" height="14" rx="2" />
                    <line x1="2" y1="10" x2="22" y2="10" />
                </svg>
            </div>
            
            <h1 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Payment Gateway</h1>
            <p class="text-muted" style="margin-bottom: 2rem;">Complete your secure transaction</p>
            
            <div style="background: var(--background); padding: 1.5rem; border-radius: var(--radius-sm); margin-bottom: 2rem; text-align: left;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Turf</span>
                    <span style="font-weight: 600;"><?php echo sanitize($turf['name']); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Date</span>
                    <span><?php echo formatDate($bookingDate); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Slots</span>
                    <span><?php echo count($slotIds); ?></span>
                </div>
                
                <?php if (($_SESSION['membership_tier'] ?? 'standard') === 'gold' && $originalAmount > $totalAmount): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: var(--foreground-muted);">
                    <span>Subtotal</span>
                    <span style="text-decoration: line-through;"><?php echo formatCurrency($originalAmount); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: #fbbf24;">
                    <span>Gold Discount (10%)</span>
                    <span>-<?php echo formatCurrency($originalAmount - $totalAmount); ?></span>
                </div>
                <?php endif; ?>
                
                <div style="border-top: 1px solid var(--border); margin: 1rem 0;"></div>
                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                    <span>Total Amount</span>
                    <span class="text-primary"><?php echo formatCurrency($totalAmount); ?></span>
                </div>
            </div>
            
            <form action="process_booking.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="turf_id" value="<?php echo $turfId; ?>">
                <input type="hidden" name="booking_date" value="<?php echo $bookingDate; ?>">
                <?php foreach ($slotIds as $sid): ?>
                    <input type="hidden" name="slot_ids[]" value="<?php echo $sid; ?>">
                <?php endforeach; ?>
                
                <button type="submit" class="btn btn-primary btn-full btn-lg">Pay & Confirm Booking</button>
                <a href="book.php?turf=<?php echo $turfId; ?>" class="btn btn-outline btn-full" style="margin-top: 1rem;">Cancel</a>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>