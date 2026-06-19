<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Revenue Adjustment Tool</h1>";

try {
    // 1. Get Current Revenue
    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status IN ('confirmed', 'completed')");
    $bookingRev = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM equipment_orders WHERE status IN ('confirmed', 'shipped', 'delivered')");
    $orderRev = $stmt->fetchColumn();

    $stmt = $pdo->query("
        SELECT COALESCE(SUM(t.entry_fee), 0) 
        FROM tournament_registrations tr 
        JOIN tournaments t ON tr.tournament_id = t.id 
        WHERE tr.payment_status = 'paid'
    ");
    $tournamentRev = $stmt->fetchColumn();

    $currentTotal = $bookingRev + $orderRev + $tournamentRev;
    echo "<p>Current Total Revenue: <strong>" . formatCurrency($currentTotal) . "</strong></p>";

    // 2. Adjust if needed
    $targetTotal = 33450; // ~33k

    if ($currentTotal > $targetTotal) {
        $ratio = $targetTotal / $currentTotal;
        echo "<p>Scaling down by factor: " . round($ratio, 4) . "</p>";

        $pdo->beginTransaction();

        // Scale Bookings
        $pdo->exec("UPDATE bookings SET total_amount = ROUND(total_amount * $ratio) WHERE status IN ('confirmed', 'completed')");
        
        // Scale Orders
        $pdo->exec("UPDATE equipment_orders SET total_amount = ROUND(total_amount * $ratio) WHERE status IN ('confirmed', 'shipped', 'delivered')");
        
        // Scale Tournaments (Entry Fee & Prize Pool)
        $pdo->exec("UPDATE tournaments SET entry_fee = ROUND(entry_fee * $ratio), prize_pool = ROUND(prize_pool * $ratio)");

        $pdo->commit();
        
        echo "<h2 style='color: green;'>✓ Success! Revenue adjusted to ~" . formatCurrency($targetTotal) . "</h2>";
        echo "<p>All transaction amounts have been scaled down proportionally.</p>";
    } else {
        echo "<p style='color: orange;'>Current revenue is already below " . formatCurrency($targetTotal) . ". No changes made.</p>";
    }

    echo "<p><a href='admin/index.php' style='display: inline-block; padding: 10px 20px; background: #39FF14; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Admin Dashboard</a></p>";

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>