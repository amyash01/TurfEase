<?php
require_once 'includes/functions.php';

$pdo = getDBConnection();

function addColumnIfNotExists($pdo, $table, $column, $definition) {
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM $table LIKE '$column'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
            echo "<div style='color: green;'>Added column '$column' to table '$table'.</div>";
        } else {
            echo "<div style='color: gray;'>Column '$column' already exists in table '$table'.</div>";
        }
    } catch (PDOException $e) {
        echo "<div style='color: red;'>Error checking/adding column '$column' in '$table': " . $e->getMessage() . "</div>";
    }
}

echo "<h2>Updating Database Schema...</h2>";

addColumnIfNotExists($pdo, 'bookings', 'cancellation_reason', 'TEXT');
addColumnIfNotExists($pdo, 'equipment_orders', 'cancellation_reason', 'TEXT');
addColumnIfNotExists($pdo, 'tournament_registrations', 'status', "ENUM('registered', 'cancelled') DEFAULT 'registered'");
addColumnIfNotExists($pdo, 'tournament_registrations', 'cancellation_reason', 'TEXT');

echo "<h3>Update Complete!</h3>";
echo "<p><a href='dashboard.php'>Go back to Dashboard</a></p>";
?>