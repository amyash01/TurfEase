<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Membership Schema</h1>";

try {
    // Check/Add membership_tier
    try {
        $pdo->query("SELECT membership_tier FROM users LIMIT 1");
        echo "<p style='color: green;'>✓ membership_tier column exists.</p>";
        // Ensure it has 'gold'
        $pdo->exec("ALTER TABLE users MODIFY COLUMN membership_tier ENUM('standard', 'gold') DEFAULT 'standard'");
        echo "<p style='color: green;'>✓ membership_tier ENUM updated.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE users ADD COLUMN membership_tier ENUM('standard', 'gold') DEFAULT 'standard'");
        echo "<p style='color: green;'>✓ Added membership_tier column.</p>";
    }

    // Check/Add membership_expiry
    try {
        $pdo->query("SELECT membership_expiry FROM users LIMIT 1");
        echo "<p style='color: green;'>✓ membership_expiry column exists.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE users ADD COLUMN membership_expiry DATE DEFAULT NULL");
        echo "<p style='color: green;'>✓ Added membership_expiry column.</p>";
    }

    // Check/Add loyalty_points
    try {
        $pdo->query("SELECT loyalty_points FROM users LIMIT 1");
        echo "<p style='color: green;'>✓ loyalty_points column exists.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE users ADD COLUMN loyalty_points INT DEFAULT 0");
        echo "<p style='color: green;'>✓ Added loyalty_points column.</p>";
    }

    echo "<p><strong>Database schema is ready for memberships.</strong></p>";
    echo "<p><a href='index.php'>Go to Home</a></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>