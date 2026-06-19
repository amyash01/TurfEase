<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Updating Tournament Status Schema</h1>";

try {
    // Modify the ENUM to include 'approved'
    echo "<p>Updating 'payment_status' column...</p>";
    $pdo->exec("ALTER TABLE tournament_registrations MODIFY COLUMN payment_status ENUM('pending', 'approved', 'paid', 'refunded') DEFAULT 'pending'");
    
    echo "<p style='color: green;'>✓ Success! Database now supports 'approved' status.</p>";
    echo "<p>You can now go to the Admin Panel and approve teams.</p>";
    echo "<p><a href='admin/tournaments.php'>Go to Admin Panel</a></p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>