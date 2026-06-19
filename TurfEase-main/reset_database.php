<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Reset Database Tool</h1>";
echo "<p style='color: red; font-weight: bold;'>WARNING: This will delete all bookings, orders, reviews, and notifications!</p>";

if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
    try {
        $pdo->beginTransaction();

        // 1. Restore Equipment Stock
        echo "<p>Restoring equipment stock...</p>";
        // Restore stock for orders that are active (not cancelled or returned)
        // Using a join update to add back quantities
        try {
            $pdo->exec("
                UPDATE equipment e 
                JOIN (
                    SELECT equipment_id, SUM(quantity) as total_qty 
                    FROM equipment_orders 
                    WHERE status NOT IN ('cancelled', 'returned') 
                    GROUP BY equipment_id
                ) eo ON e.id = eo.equipment_id 
                SET e.stock_quantity = e.stock_quantity + eo.total_qty
            ");
        } catch (Exception $e) {
            echo "<p style='color: orange;'>Note: Could not restore stock (maybe no orders exist).</p>";
        }

        // 2. Clear Transaction Tables
        $tables = ['bookings', 'equipment_orders', 'tournament_registrations', 'reviews', 'notifications'];
        foreach ($tables as $table) {
            echo "<p>Clearing $table...</p>";
            $pdo->exec("DELETE FROM $table");
            // Reset auto-increment counter
            $pdo->exec("ALTER TABLE $table AUTO_INCREMENT = 1");
        }

        // 3. Reset States
        echo "<p>Resetting time slots...</p>";
        $pdo->exec("UPDATE time_slots SET is_booked = 0");
        
        echo "<p>Resetting tournament counters...</p>";
        $pdo->exec("UPDATE tournaments SET registered_teams = 0");
        
        echo "<p>Resetting user loyalty points...</p>";
        $pdo->exec("UPDATE users SET loyalty_points = 0");

        $pdo->commit();
        echo "<h2 style='color: green;'>✓ Database Reset Successful!</h2>";
        echo "<p>All transactional data has been cleared. Users, Turfs, and Equipment items remain.</p>";
        echo "<p><a href='admin/index.php' style='display: inline-block; padding: 10px 20px; background: #39FF14; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Admin Dashboard</a></p>";

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "<h2 style='color: red;'>Error: " . $e->getMessage() . "</h2>";
    }
} else {
    ?>
    <form method="POST" onsubmit="return confirm('Are you absolutely sure? This cannot be undone.');">
        <p>This action will:</p>
        <ul>
            <li>Delete all Bookings</li>
            <li>Delete all Equipment Orders (and restore stock)</li>
            <li>Delete all Tournament Registrations</li>
            <li>Delete all Reviews and Notifications</li>
            <li>Reset Loyalty Points to 0</li>
            <li>Mark all Time Slots as available</li>
        </ul>
        <input type="hidden" name="confirm" value="yes">
        <button type="submit" style="background: #ef4444; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer;">Yes, Reset Everything</button>
        <a href="admin/index.php" style="margin-left: 1rem; color: #666; text-decoration: none;">Cancel</a>
    </form>
    <?php
}
echo "</body></html>";
?>