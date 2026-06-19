<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Notifications System</h1>";

try {
    // Create notifications table
    $sql = "CREATE TABLE IF NOT EXISTS notifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✓ Notifications table created successfully.</p>";
    
    // Test notification
    if (isset($_SESSION['user_id'])) {
        createNotification($_SESSION['user_id'], "System test: Notifications are working! 🔔");
        echo "<p style='color: green;'>✓ Sent a test notification to your account.</p>";
    } else {
        echo "<p>Login to see the test notification.</p>";
    }

    echo "<p><strong>Problem Solved:</strong> The notifications table was missing, so alerts were failing silently.</p>";
    echo "<p><a href='index.php'>Go to Home</a></p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>