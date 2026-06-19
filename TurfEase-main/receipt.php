<?php
$pageTitle = 'Receipt';
require_once 'includes/auth.php';
requireLogin();

$type = $_GET['type'] ?? '';
$id = intval($_GET['id'] ?? 0);
$pdo = getDBConnection();
$receipt = null;

if ($type === 'booking') {
    $stmt = $pdo->prepare("
        SELECT b.*, t.name as item_name, t.location, u.name as user_name, u.email as user_email
        FROM bookings b
        JOIN turfs t ON b.turf_id = t.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = ? AND b.user_id = ?
    ");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $data = $stmt->fetch();
    
    if ($data) {
        $receipt = [
            'id' => 'BK-' . str_pad($data['id'], 6, '0', STR_PAD_LEFT),
            'date' => $data['created_at'],
            'customer' => $data['user_name'],
            'email' => $data['user_email'],
            'item' => $data['item_name'],
            'details' => formatDate($data['booking_date']) . ' | ' . formatTime($data['start_time']) . ' - ' . formatTime($data['end_time']),
            'location' => $data['location'],
            'amount' => $data['total_amount'],
            'status' => $data['payment_status'] === 'paid' ? 'Paid' : ucfirst($data['payment_status']),
            'method' => $data['payment_method'] ?? 'Online',
            'txn_id' => $data['transaction_id'] ?? '-'
        ];
    }
} elseif ($type === 'order') {
    $stmt = $pdo->prepare("
        SELECT eo.*, e.name as item_name, u.name as user_name, u.email as user_email
        FROM equipment_orders eo
        JOIN equipment e ON eo.equipment_id = e.id
        JOIN users u ON eo.user_id = u.id
        WHERE eo.id = ? AND eo.user_id = ?
    ");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $data = $stmt->fetch();
    
    if ($data) {
        $details = ($data['order_type'] === 'rent') 
            ? 'Rental: ' . formatDate($data['rent_start_date']) . ' to ' . formatDate($data['rent_end_date'])
            : 'Purchase';
            
        $receipt = [
            'id' => 'ORD-' . str_pad($data['id'], 6, '0', STR_PAD_LEFT),
            'date' => $data['created_at'],
            'customer' => $data['user_name'],
            'email' => $data['user_email'],
            'item' => $data['item_name'] . ' (x' . $data['quantity'] . ')',
            'details' => $details,
            'location' => 'Pro Shop Order',
            'amount' => $data['total_amount'],
            'status' => $data['payment_status'] === 'paid' ? 'Paid' : ucfirst($data['status']), // Fallback to order status if payment_status is pending
            'method' => 'Online',
            'txn_id' => '-'
        ];
    }
} elseif ($type === 'tournament') {
    $stmt = $pdo->prepare("
        SELECT tr.*, t.name as item_name, t.location, t.entry_fee, u.name as user_name, u.email as user_email
        FROM tournament_registrations tr
        JOIN tournaments t ON tr.tournament_id = t.id
        JOIN users u ON tr.user_id = u.id
        WHERE tr.id = ? AND tr.user_id = ?
    ");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $data = $stmt->fetch();
    
    if ($data) {
        $receipt = [
            'id' => 'TRN-' . str_pad($data['id'], 6, '0', STR_PAD_LEFT),
            'date' => $data['created_at'],
            'customer' => $data['user_name'],
            'email' => $data['user_email'],
            'item' => $data['item_name'] . ' (Team: ' . $data['team_name'] . ')',
            'details' => 'Tournament Registration',
            'location' => $data['location'],
            'amount' => $data['entry_fee'],
            'status' => $data['payment_status'] === 'paid' ? 'Paid' : ucfirst($data['payment_status']),
            'method' => 'Online',
            'txn_id' => '-'
        ];
    }
}

if (!$receipt) {
    setFlash('error', 'Receipt not found.');
    redirect('dashboard.php');
}

require_once 'includes/header.php';
?>

<section class="section" style="padding-top: 8rem; min-height: 80vh;">
    <div class="container" style="max-width: 600px;">
        <div class="receipt-card" style="background: #fff; color: #000; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow-lg);">
            <div class="no-print" style="text-align: right; margin-bottom: 1rem;">
                <a href="dashboard.php" style="color: #666; text-decoration: none; font-size: 1.5rem; line-height: 1;">&times;</a>
            </div>
            
            <div style="text-align: center; border-bottom: 2px dashed #ccc; padding-bottom: 2rem; margin-bottom: 2rem;">
                <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem; color: #000;">TurfEase</h1>
                <p style="color: #666;">Payment Receipt</p>
            </div>
            
            <!-- QR Code Section -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <?php $qrData = urlencode("RECEIPT:{$receipt['id']}|USER:{$_SESSION['user_id']}"); ?>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo $qrData; ?>" alt="QR Code" style="border: 1px solid #eee; padding: 0.5rem; border-radius: 8px;">
                <p style="font-size: 0.75rem; color: #999; margin-top: 0.5rem;">Scan at venue for check-in</p>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 2rem;">
                <div>
                    <div style="font-size: 0.875rem; color: #666;">Billed To</div>
                    <div style="font-weight: 600;"><?php echo sanitize($receipt['customer']); ?></div>
                    <div style="font-size: 0.875rem; color: #666;"><?php echo sanitize($receipt['email']); ?></div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.875rem; color: #666;">Receipt No</div>
                    <div style="font-weight: 600;"><?php echo $receipt['id']; ?></div>
                    <div style="font-size: 0.875rem; color: #666;"><?php echo formatDate($receipt['date']); ?></div>
                </div>
            </div>
            
            <table style="width: 100%; margin-bottom: 2rem; border-collapse: collapse;">
                <tr style="border-bottom: 1px solid #eee;">
                    <th style="text-align: left; padding: 0.5rem 0; color: #666;">Description</th>
                    <th style="text-align: right; padding: 0.5rem 0; color: #666;">Amount</th>
                </tr>
                <tr>
                    <td style="padding: 1rem 0;">
                        <div style="font-weight: 600;"><?php echo sanitize($receipt['item']); ?></div>
                        <div style="font-size: 0.875rem; color: #666;"><?php echo sanitize($receipt['details']); ?></div>
                        <div style="font-size: 0.75rem; color: #999;"><?php echo sanitize($receipt['location']); ?></div>
                    </td>
                    <td style="text-align: right; padding: 1rem 0; font-weight: 600;">
                        <?php echo formatCurrency($receipt['amount']); ?>
                    </td>
                </tr>
            </table>
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 2px solid #000; padding-top: 1rem;">
                <div style="font-size: 0.875rem;">
                    <div>Status: <span style="font-weight: 600; color: #22c55e;"><?php echo $receipt['status']; ?></span></div>
                    <div style="color: #666;">TXN: <?php echo $receipt['txn_id']; ?></div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.875rem; color: #666;">Total Paid</div>
                    <div style="font-size: 1.5rem; font-weight: 800;"><?php echo formatCurrency($receipt['amount']); ?></div>
                </div>
            </div>
            
            <div class="no-print" style="margin-top: 2rem; text-align: center;">
                <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
                <a href="dashboard.php" class="btn btn-outline" style="margin-left: 1rem; color: #000; border-color: #ccc;">Back to Dashboard</a>
            </div>
        </div>
    </div>
</section>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .receipt-card, .receipt-card * {
            visibility: visible;
        }
        .receipt-card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            box-shadow: none !important;
            border: none !important;
        }
        .no-print {
            display: none !important;
        }
        .section {
            padding: 0 !important;
        }
    }
</style>

<?php require_once 'includes/footer.php'; ?>