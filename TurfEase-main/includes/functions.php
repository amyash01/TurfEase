<?php
/**
 * TurfEase - Helper Functions
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Sanitize user input
 */
function sanitize($input) {
    if ($input === null) {
        return '';
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if user is partner or admin
 */
function isPartnerOrAdmin() {
    return isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'partner');
}

/**
 * Require user to be logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Please login to continue.';
        redirect('login.php');
    }
}

/**
 * Require admin access
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['error'] = 'Access denied. Admin privileges required.';
        redirect('index.php');
    }
}

/**
 * Require partner or admin access
 */
function requirePartnerOrAdmin() {
    requireLogin();
    if (!isPartnerOrAdmin()) {
        $_SESSION['error'] = 'Access denied. Partner privileges required.';
        redirect('index.php');
    }
}

/**
 * Format currency (INR)
 */
function formatCurrency($amount) {
    return '₹' . number_format($amount, 0);
}

/**
 * Format date
 */
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

/**
 * Format time
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

/**
 * Get user by ID
 */
function getUserById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Get all turfs
 */
function getAllTurfs($sportType = null) {
    $pdo = getDBConnection();
    $sql = "SELECT * FROM turfs WHERE is_active = 1";
    $params = [];
    
    if ($sportType) {
        $sql .= " AND sport_type = ?";
        $params[] = $sportType;
    }
    
    $sql .= " ORDER BY rating DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get turf by ID
 */
function getTurfById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM turfs WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Get available time slots for a turf on a specific date
 */
function getAvailableSlots($turfId, $date) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT * FROM time_slots 
        WHERE turf_id = ? AND slot_date = ? AND is_booked = 0
        ORDER BY start_time
    ");
    $stmt->execute([$turfId, $date]);
    return $stmt->fetchAll();
}

/**
 * Get all tournaments
 */
function getAllTournaments($status = 'upcoming') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM tournaments WHERE status = ? ORDER BY start_date");
    $stmt->execute([$status]);
    return $stmt->fetchAll();
}

/**
 * Get all equipment
 */
function getAllEquipment($category = null) {
    $pdo = getDBConnection();
    $sql = "SELECT * FROM equipment WHERE stock_quantity > 0";
    $params = [];
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get user bookings
 */
function getUserBookings($userId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT b.*, t.name as turf_name, t.location, t.image_url
        FROM bookings b
        JOIN turfs t ON b.turf_id = t.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Get user tournament registrations
 */
function getUserRegistrations($userId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT tr.*, t.name as tournament_name, t.sport_type, t.start_date, t.end_date, t.location, t.status as tournament_status
        FROM tournament_registrations tr
        JOIN tournaments t ON tr.tournament_id = t.id
        WHERE tr.user_id = ?
        ORDER BY tr.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Get user orders
 */
function getUserOrders($userId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT eo.*, e.name as item_name, e.image_url
        FROM equipment_orders eo
        JOIN equipment e ON eo.equipment_id = e.id
        WHERE eo.user_id = ?
        ORDER BY eo.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash messages
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Get absolute image URL
 */
function getImageUrl($path) {
    $path = trim($path ?? '');
    if (empty($path)) {
        $path = 'images/turf-placeholder.jpg';
    }
    if (strpos($path, 'http') === 0) {
        return $path;
    }
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Register a new user
 */
function registerUser($name, $email, $phone, $password, $role = 'user') {
    $pdo = getDBConnection();
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email already registered.'];
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Validate role
    $allowedRoles = ['user', 'partner'];
    if (!in_array($role, $allowedRoles)) $role = 'user';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->execute([$name, $email, $phone, $hashedPassword, $role]);
        return ['success' => true, 'message' => 'Registration successful! Please login.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Login user
 */
function loginUser($email, $password) {
    $pdo = getDBConnection();
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['membership_tier'] = $user['membership_tier'] ?? 'standard';
        $_SESSION['membership_expiry'] = $user['membership_expiry'] ?? null;
        $_SESSION['loyalty_points'] = $user['loyalty_points'] ?? 0;
        session_regenerate_id(true); // Prevent session fixation attacks
        return ['success' => true, 'message' => 'Login successful!', 'role' => $user['role']];
    }
    
    return ['success' => false, 'message' => 'Invalid email or password.'];
}

/**
 * Logout user
 */
function logoutUser() {
    session_unset();
    session_destroy();
    return ['success' => true, 'message' => 'Logged out successfully.'];
}

/**
 * Update user profile
 */
function updateProfile($userId, $name, $phone) {
    $pdo = getDBConnection();
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $userId]);
        
        // Update session
        $_SESSION['user_name'] = $name;
        
        return ['success' => true, 'message' => 'Profile updated successfully.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed.'];
    }
}

/**
 * Change password
 */
function changePassword($userId, $currentPassword, $newPassword) {
    $pdo = getDBConnection();
    
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'message' => 'Incorrect current password.'];
    }
    
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$newHash, $userId]);
        return ['success' => true, 'message' => 'Password changed successfully.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Password update failed.'];
    }
}

/**
 * Get reviews for a turf
 */
function getTurfReviews($turfId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as user_name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.turf_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$turfId]);
    return $stmt->fetchAll();
}

/**
 * Calculate Dynamic Price
 */
function calculateDynamicPrice($basePrice, $date, $startTime, $membershipTier) {
    $price = $basePrice;
    $isWeekend = (date('N', strtotime($date)) >= 6); // 6 = Sat, 7 = Sun
    $hour = intval(date('H', strtotime($startTime)));
    $isPeak = ($hour >= 18 && $hour <= 22); // 6 PM - 10 PM

    // Weekend Surcharge (+20%)
    if ($isWeekend) {
        $price *= 1.20;
    }
    
    // Peak Hour Surcharge (+20%)
    if ($isPeak) {
        $price *= 1.20;
    }

    // Membership Discount (-10%)
    if ($membershipTier === 'gold') {
        $price *= 0.90;
    }

    return [
        'total' => round($price, 2),
        'is_weekend' => $isWeekend,
        'is_peak' => $isPeak,
        'discount' => ($membershipTier === 'gold')
    ];
}

/**
 * Get unread notifications for a user
 */
function getUnreadNotifications($userId) {
    $pdo = getDBConnection();
    try {
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Create a notification
 */
function createNotification($userId, $message) {
    $pdo = getDBConnection();
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $stmt->execute([$userId, $message]);
    } catch (PDOException $e) {
        // Auto-create table if missing (Error 1146)
        if ($e->errorInfo[1] == 1146) {
             try {
                 $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    user_id INT NOT NULL,
                    message TEXT NOT NULL,
                    is_read BOOLEAN DEFAULT FALSE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )");
                // Retry insertion manually to avoid recursion loop
                $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                $stmt->execute([$userId, $message]);
             } catch (Exception $ex) {
                 // Silently fail if recovery fails
             }
        } else {
            throw $e; // Rethrow other errors so they aren't swallowed
        }
    }
}

/**
 * Mark all notifications as read
 */
function markNotificationsRead($userId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$userId]);
}

/**
 * Send Email
 */
function sendEmail($to, $subject, $message) {
    // Return immediately to prevent timeout delays on localhost
    return true;

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: TurfEase <no-reply@turfease.com>' . "\r\n";
    
    try {
        // On local XAMPP/WAMP, mail() attempts to connect to a mail server.
        // If not configured, it waits for a timeout (usually 60 seconds), causing the page to hang.
        if ($_SERVER['SERVER_NAME'] !== 'localhost' && $_SERVER['SERVER_NAME'] !== '127.0.0.1') {
            @mail($to, $subject, $message, $headers);
        }
        return true;
    } catch (Exception $e) {
        return false;
    }
}
