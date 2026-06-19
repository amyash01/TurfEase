<?php
$pageTitle = 'Cancel Order';
require_once 'includes/auth.php';
requireLogin();

$type = $_GET['type'] ?? '';
$id = intval($_GET['id'] ?? 0);
$pdo = getDBConnection();
$item = null;
$needsReason = false;

// Fetch Item based on type
if ($type === 'booking') {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $item = $stmt->fetch();
    if ($item && $item['status'] === 'confirmed') $needsReason = true;
} elseif ($type === 'order') {
    $stmt = $pdo->prepare("SELECT * FROM equipment_orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $item = $stmt->fetch();
    if ($item && $item['status'] === 'confirmed') $needsReason = true;
} elseif ($type === 'tournament') {
    $stmt = $pdo->prepare("SELECT * FROM tournament_registrations WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $item = $stmt->fetch();
    if ($item && $item['payment_status'] === 'paid') $needsReason = true;
}

if (!$item) {
    setFlash('error', 'Item not found or cannot be cancelled.');
    redirect('dashboard.php');
}

// Handle Cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reason = sanitize($_POST['reason'] ?? '');
    
    if ($needsReason && empty($reason)) {
        $error = "Please provide a reason for cancellation.";
    } else {
        $pdo->beginTransaction();
        try {
        if ($type === 'booking') {
            if ($item['status'] !== 'cancelled') {
                try {
                    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled', cancellation_reason = ? WHERE id = ?");
                    $stmt->execute([$reason, $id]);
                } catch (PDOException $e) {
                    // Fallback if column missing
                    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
                    $stmt->execute([$id]);
                }
                // Free up the slot
                $stmt = $pdo->prepare("UPDATE time_slots SET is_booked = 0 WHERE id = ?");
                $stmt->execute([$item['slot_id']]);
            }
        } elseif ($type === 'order') {
            if ($item['status'] !== 'cancelled') {
                try {
                    $stmt = $pdo->prepare("UPDATE equipment_orders SET status = 'cancelled', cancellation_reason = ? WHERE id = ?");
                    $stmt->execute([$reason, $id]);
                } catch (PDOException $e) {
                    $stmt = $pdo->prepare("UPDATE equipment_orders SET status = 'cancelled' WHERE id = ?");
                    $stmt->execute([$id]);
                }
                // Return stock
                $stmt = $pdo->prepare("UPDATE equipment SET stock_quantity = stock_quantity + ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['equipment_id']]);
            }
        } elseif ($type === 'tournament') {
            $currentStatus = $item['status'] ?? 'registered';
            if ($currentStatus !== 'cancelled') {
                try {
                    $stmt = $pdo->prepare("UPDATE tournament_registrations SET status = 'cancelled', cancellation_reason = ? WHERE id = ?");
                    $stmt->execute([$reason, $id]);
                } catch (PDOException $e) {
                    try {
                        $stmt = $pdo->prepare("UPDATE tournament_registrations SET status = 'cancelled' WHERE id = ?");
                        $stmt->execute([$id]);
                    } catch (PDOException $e2) {}
                }
                // Decrease team count
                $stmt = $pdo->prepare("UPDATE tournaments SET registered_teams = GREATEST(0, registered_teams - 1) WHERE id = ?");
                $stmt->execute([$item['tournament_id']]);
            }
        }
        
        $pdo->commit();
        setFlash('success', 'Cancellation successful.');
        redirect('dashboard.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            setFlash('error', 'Cancellation failed: ' . $e->getMessage());
            redirect('dashboard.php');
        }
    }
}

// If immediate cancellation (no reason needed), process it via POST check above or auto-submit if we want, 
// but for safety, let's show a confirmation page even for immediate cancels, or just the form if reason needed.
// If no reason needed, we can just show a "Confirm Cancellation" button.

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem; min-height: 60vh;">
    <div class="container" style="max-width: 500px;">
        <div style="background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h1 style="font-size: 1.5rem; margin: 0;">Cancel <?php echo ucfirst($type); ?></h1>
                <a href="dashboard.php" style="color: var(--foreground-muted);"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg></a>
            </div>
            
            <p style="color: var(--foreground-muted); margin-bottom: 1.5rem;">
                Are you sure you want to cancel this <?php echo $type; ?>?
                <?php if ($needsReason): ?>
                <br><span style="color: var(--warning); font-size: 0.875rem;">Note: Since this order is confirmed, please provide a reason.</span>
                <?php endif; ?>
            </p>
            
            <form method="POST">
                <?php if ($needsReason): ?>
                <div class="form-group">
                    <label for="reason">Reason for Cancellation</label>
                    <textarea name="reason" id="reason" rows="3" required placeholder="e.g., Change of plans, Found another turf..." style="width: 100%; padding: 0.75rem; background: var(--input); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--foreground);"></textarea>
                </div>
                <?php endif; ?>
                
                <div class="form-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <a href="dashboard.php" class="btn btn-outline" style="text-align: center;">Go Back</a>
                    <button type="submit" class="btn btn-primary" style="background: var(--error); border-color: var(--error); color: white;">Confirm Cancel</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>