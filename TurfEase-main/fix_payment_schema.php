<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Payment Schema</h1>";

try {
    // Check bookings table for payment_method
    try {
        $pdo->query("SELECT payment_method FROM bookings LIMIT 1");
        echo "<p style='color: green;'>✓ payment_method column exists in bookings.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN payment_method VARCHAR(50) DEFAULT 'Online'");
        echo "<p style='color: green;'>✓ Added payment_method column to bookings.</p>";
    }

    // Check bookings table for transaction_id
    try {
        $pdo->query("SELECT transaction_id FROM bookings LIMIT 1");
        echo "<p style='color: green;'>✓ transaction_id column exists in bookings.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN transaction_id VARCHAR(100)");
        echo "<p style='color: green;'>✓ Added transaction_id column to bookings.</p>";
    }

    // Clean up wallet columns if they exist (optional, but good for cleanup)
    // $pdo->exec("ALTER TABLE users DROP COLUMN wallet_balance");
    // $pdo->exec("DROP TABLE IF EXISTS wallet_transactions");

    echo "<p><strong>Database schema is ready for payments.</strong></p>";
    echo "<p><a href='index.php'>Go to Home</a></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>