<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Membership Database Error</h1>";

try {
    // 1. Fix membership_expiry column
    echo "<p>Checking 'membership_expiry' column...</p>";
    try {
        $pdo->query("SELECT membership_expiry FROM users LIMIT 1");
        echo "<p style='color: green;'>✓ Column 'membership_expiry' exists.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE users ADD COLUMN membership_expiry DATE DEFAULT NULL");
        echo "<p style='color: green;'>✓ Fixed: Added 'membership_expiry' column.</p>";
    }

    // 2. Fix membership_tier column
    try {
        $pdo->query("SELECT membership_tier FROM users LIMIT 1");
        echo "<p style='color: green;'>✓ Column 'membership_tier' exists.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE users ADD COLUMN membership_tier ENUM('standard', 'gold') DEFAULT 'standard'");
        echo "<p style='color: green;'>✓ Fixed: Added 'membership_tier' column.</p>";
    }
    
    // 3. Fix loyalty_points column
    try {
        $pdo->query("SELECT loyalty_points FROM users LIMIT 1");
        echo "<p style='color: green;'>✓ Column 'loyalty_points' exists.</p>";
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE users ADD COLUMN loyalty_points INT DEFAULT 0");
        echo "<p style='color: green;'>✓ Fixed: Added 'loyalty_points' column.</p>";
    }

    echo "<hr>";
    echo "<p><strong>The 'Column not found' error is resolved.</strong></p>";
    echo "<p><a href='membership.php'>Try Upgrading Again</a></p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>