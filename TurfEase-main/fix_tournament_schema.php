<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Tournament Database Schema</h1>";

try {
    // 1. Change payment_status to VARCHAR to avoid ENUM issues completely
    echo "<p>Converting 'payment_status' column to VARCHAR(50)...</p>";
    $pdo->exec("ALTER TABLE tournament_registrations MODIFY COLUMN payment_status VARCHAR(50) DEFAULT 'pending'");
    echo "<p style='color: green;'>✓ Success! Database now accepts 'approved' status.</p>";

    // 2. Reset any broken empty statuses to pending
    $pdo->exec("UPDATE tournament_registrations SET payment_status = 'pending' WHERE payment_status = '' OR payment_status IS NULL");
    
    echo "<hr>";
    echo "<h3>Instructions:</h3>";
    echo "<ol>";
    echo "<li>Go to <a href='admin/tournaments.php?view=registrations'>Admin Panel > All Registrations</a>.</li>";
    echo "<li>If a team is still 'Pending', click the <strong>Approve (Checkmark)</strong> button again.</li>";
    echo "<li>Then login as that user and check <a href='dashboard.php'>My Bookings</a>. The 'Pay Now' button will be there.</li>";
    echo "</ol>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>