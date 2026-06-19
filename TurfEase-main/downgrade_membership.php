<?php
/**
 * Cron Job: Downgrade Expired Memberships
 * Run this script daily via Task Scheduler (Windows) or Cron (Linux)
 * Command: php c:\xampp\htdocs\TurfEase(1)\cron\downgrade_membership.php
 */

// Include necessary files
require_once __DIR__ . '/../includes/functions.php';

echo "Starting membership check...\n";

$pdo = getDBConnection();
$today = date('Y-m-d');
$count = 0;

try {
    // Find users with expired gold membership
    // Valid until means inclusive, so we check if expiry date is strictly less than today
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE membership_tier = 'gold' AND membership_expiry < ?");
    $stmt->execute([$today]);
    $expiredUsers = $stmt->fetchAll();

    if (empty($expiredUsers)) {
        echo "No expired memberships found.\n";
        exit;
    }

    echo "Found " . count($expiredUsers) . " expired memberships.\n";

    $pdo->beginTransaction();

    foreach ($expiredUsers as $user) {
        // Downgrade user
        $updateStmt = $pdo->prepare("UPDATE users SET membership_tier = 'standard', membership_expiry = NULL WHERE id = ?");
        $updateStmt->execute([$user['id']]);

        // Create notification
        createNotification($user['id'], "Your Gold Membership has expired. You have been downgraded to Standard tier.");
        
        echo "Downgraded user: {$user['name']} ({$user['email']})\n";
        $count++;
    }

    $pdo->commit();
    echo "Completed. Total users downgraded: $count\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Error: " . $e->getMessage() . "\n";
}
?>