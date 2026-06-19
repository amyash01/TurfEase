<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Tournament Status Issue</h1>";

try {
    // 1. Fix ENUM definition to include 'approved'
    echo "<p>Updating database schema for 'payment_status'...</p>";
    // We use a raw query to modify the column definition
    $pdo->exec("ALTER TABLE tournament_registrations MODIFY COLUMN payment_status ENUM('pending', 'approved', 'paid', 'refunded') DEFAULT 'pending'");
    echo "<p style='color: green;'>✓ Schema updated successfully. 'approved' status is now supported.</p>";

    // 2. Fix any broken records (empty strings from failed updates)
    echo "<p>Checking for records with invalid status...</p>";
    $stmt = $pdo->prepare("UPDATE tournament_registrations SET payment_status = 'pending' WHERE payment_status = '' OR payment_status IS NULL");
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>Fixed " . $stmt->rowCount() . " records with invalid status (reset to Pending).</p>";
        echo "<p><strong>Action Required:</strong> Please go to the Admin Panel and re-approve these teams.</p>";
    } else {
        echo "<p style='color: green;'>✓ No invalid records found.</p>";
    }

    echo "<hr>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Go to <a href='admin/tournaments.php?view=registrations'>Admin > All Registrations</a></li>";
    echo "<li>If you see any teams that should be approved but are 'Pending', click the <strong>Approve (Checkmark)</strong> button again.</li>";
    echo "<li>Then go to <a href='dashboard.php'>My Bookings</a> to see the 'Pay Now' button.</li>";
    echo "</ol>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>