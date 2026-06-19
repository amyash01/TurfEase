<?php
require_once 'includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $message = "<p style='color: red;'>All fields are required.</p>";
    } else {
        $pdo = getDBConnection();
        try {
            // Check if email exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                // Update existing to admin
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, password = ?, role = 'admin' WHERE email = ?");
                $stmt->execute([$name, $phone, $hashedPassword, $email]);
                $message = "<p style='color: green;'>User updated to Admin successfully.</p>";
            } else {
                // Create new admin
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'admin')");
                $stmt->execute([$name, $email, $phone, $hashedPassword]);
                $message = "<p style='color: green;'>New Admin created successfully.</p>";
            }
        } catch (PDOException $e) {
            $message = "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; padding: 2rem; max-width: 500px; margin: 0 auto;">
    <h1>Create/Update Admin</h1>
    <?php echo $message; ?>
    <form method="POST">
        <div style="margin-bottom: 1rem;"><label>Name:</label><br><input type="text" name="name" required style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 1rem;"><label>Email:</label><br><input type="email" name="email" required style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 1rem;"><label>Phone:</label><br><input type="text" name="phone" style="width: 100%; padding: 8px;"></div>
        <div style="margin-bottom: 1rem;"><label>Password:</label><br><input type="text" name="password" required style="width: 100%; padding: 8px;"></div>
        <button type="submit" style="padding: 10px 20px; background: #39FF14; border: none; cursor: pointer; font-weight: bold;">Create Admin</button>
    </form>
    <p><a href="login.php">Go to Login</a></p>
</body>
</html>