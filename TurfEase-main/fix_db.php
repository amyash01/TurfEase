<?php
require_once 'includes/functions.php';

$pdo = getDBConnection();

$commands = [
    "ALTER TABLE bookings ADD COLUMN cancellation_reason TEXT",
    "ALTER TABLE equipment_orders ADD COLUMN cancellation_reason TEXT",
    "ALTER TABLE tournament_registrations ADD COLUMN status ENUM('registered', 'cancelled') DEFAULT 'registered'",
    "ALTER TABLE tournament_registrations ADD COLUMN cancellation_reason TEXT"
];

echo "<h1>Fixing Database Schema...</h1>";

foreach ($commands as $sql) {
    try {
        $pdo->exec($sql);
        echo "<div style='color: green; margin: 10px 0;'><strong>Success:</strong> $sql</div>";
    } catch (PDOException $e) {
        // Check for "Duplicate column name" error (Code 1060)
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1060) {
            echo "<div style='color: gray; margin: 10px 0;'><em>Skipped (Already exists):</em> $sql</div>";
        } else {
            echo "<div style='color: red; margin: 10px 0;'><strong>Error:</strong> " . $e->getMessage() . "</div>";
        }
    }
}

echo "<hr>";
echo "<h3>Database update process finished.</h3>";
echo "<p>You can now try to cancel your booking again.</p>";
echo "<a href='dashboard.php' style='padding: 10px 20px; background: #39FF14; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go to Dashboard</a>";
?>