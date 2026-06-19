<?php
require_once 'includes/functions.php';
$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Fixing Wallet Database Error</h1>";

try {
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'wallet_balance'");
    if ($stmt->fetch()) {
        echo "<p style='color: green;'>✓ 'wallet_balance' column already exists.</p>";
    } else {
        echo "<p>Adding 'wallet_balance' column to users table...</p>";
        $pdo->exec("ALTER TABLE users ADD COLUMN wallet_balance DECIMAL(10, 2) DEFAULT 0.00");
        echo "<p style='color: green;'>✓ Successfully added 'wallet_balance' column.</p>";
    }

    // Check for wallet_transactions table
    $pdo->exec("CREATE TABLE IF NOT EXISTS wallet_transactions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        type ENUM('credit', 'debit') NOT NULL,
        description VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "<p style='color: green;'>✓ Verified wallet_transactions table.</p>";

    echo "<hr>";
    echo "<p><strong>The Fatal Error should be resolved now.</strong></p>";
    echo "<p><a href='index.php'>Go to Home</a></p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
echo "</body></html>";
?>