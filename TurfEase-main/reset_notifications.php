<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Resetting Notifications System</h1>";

try {
    // 1. Drop existing table to clear any schema issues
    $pdo->exec("DROP TABLE IF EXISTS notifications");
    echo "<p>✓ Dropped old notifications table.</p>";

    // 2. Recreate table with correct schema
    $sql = "CREATE TABLE notifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "<p style='color: green;'>✓ Created fresh notifications table.</p>";
    
    // 3. Send test notification
    if (isset($_SESSION['user_id'])) {
        createNotification($_SESSION['user_id'], "Hello! Your notifications are now working perfectly. 🚀");
        echo "<p style='color: green;'>✓ Sent a test notification to your account.</p>";
        echo "<p><a href='notifications.php' style='display: inline-block; padding: 10px 20px; background: #39FF14; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold;'>Check Notifications</a></p>";
    } else {
        echo "<p>Please <a href='login.php'>login</a> to see the test notification.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>