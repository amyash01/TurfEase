<?php
require_once 'includes/functions.php';

$email = "rohan@turfease.com";
$password = "Admin@123";

$pdo = getDBConnection();

echo "<html><body style='font-family: sans-serif; padding: 2rem;'>";
echo "<h1>Diagnosing & Fixing Login for <span style='color: blue'>$email</span></h1>";

try {
    // 1. Check Password Column Length
    echo "<h3>Step 1: Checking Database Schema</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE users password");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $type = $row['Type'] ?? 'Unknown';
        echo "Password column type: <strong>" . htmlspecialchars($type) . "</strong><br>";
        
        if (preg_match('/varchar\((\d+)\)/i', $type, $matches)) {
            $length = intval($matches[1]);
            if ($length < 60) {
                echo "<span style='color:red'>WARNING: Password column length ($length) is too short for hashes. Expanding to 255...</span><br>";
                $pdo->exec("ALTER TABLE users MODIFY COLUMN password VARCHAR(255)");
                echo "<span style='color:green'>✓ Fixed: Password column expanded.</span><br>";
            } else {
                echo "<span style='color:green'>✓ OK: Password column length is sufficient.</span><br>";
            }
        }
    } catch (Exception $e) {
        echo "Could not check schema (might not be MySQL): " . $e->getMessage() . "<br>";
    }

    // 2. Clean up existing user (handle potential duplicates or spaces)
    echo "<h3>Step 2: Cleaning Old Records</h3>";
    $stmt = $pdo->prepare("DELETE FROM users WHERE email LIKE ?");
    $stmt->execute(['rohan@turfease.com%']); // Matches 'rohan@turfease.com' and 'rohan@turfease.com '
    echo "✓ Removed old entries for $email.<br>";

    // 3. Create new admin
    echo "<h3>Step 3: Creating New Admin Account</h3>";
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'admin')");
    $stmt->execute(['Rohan Admin', $email, '9876543210', $hash]);
    echo "✓ Created new admin account.<br>";

    // 4. Verify
    echo "<h3>Step 4: Verification Check</h3>";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "User found in DB. ID: " . $user['id'] . "<br>";
        if (password_verify($password, $user['password'])) {
            echo "<h2 style='color:green'>SUCCESS! Login is verified.</h2>";
            echo "<div style='background: #f0fdf4; border: 1px solid #22c55e; padding: 1rem; border-radius: 8px; margin-top: 1rem;'>";
            echo "<strong>Credentials:</strong><br>";
            echo "Email: <code>$email</code><br>";
            echo "Password: <code>$password</code>";
            echo "</div>";
            echo "<p><a href='login.php' style='display: inline-block; padding: 10px 20px; background: #39FF14; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 1rem;'>Go to Login Page</a></p>";
        } else {
            echo "<h2 style='color:red'>FAILURE: Password verification failed.</h2>";
            echo "This usually means the password hash was truncated or corrupted during insertion.<br>";
            echo "Stored Hash Length: " . strlen($user['password']) . " (Should be >= 60)<br>";
        }
    } else {
        echo "<h2 style='color:red'>FAILURE: User not found after insertion.</h2>";
    }

} catch (PDOException $e) {
    echo "<h2 style='color:red'>Database Error</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
echo "</body></html>";
?>