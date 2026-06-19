<?php
require_once 'includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlash('error', 'Invalid request.');
        redirect('membership.php');
    }

    // Enforce correct amount server-side to prevent tampering
    $amount = 499.00;
    
    $pdo = getDBConnection();

    try {
        $pdo->beginTransaction();
        
        $expiryDate = date('Y-m-d', strtotime('+30 days'));
        // Update user membership
        $stmt = $pdo->prepare("UPDATE users SET membership_tier = 'gold', membership_expiry = ? WHERE id = ?");
        $stmt->execute([$expiryDate, $_SESSION['user_id']]);
        
        // Award Loyalty Points (1 point per ₹100)
        $pointsEarned = floor($amount / 100);
        if ($pointsEarned > 0) {
            $stmt = $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points + ? WHERE id = ?");
            $stmt->execute([$pointsEarned, $_SESSION['user_id']]);
        }
        
        try {
            // Create Notification
            createNotification($_SESSION['user_id'], "Welcome to Gold Membership! You earned $pointsEarned loyalty points.");
        } catch (Exception $e) {
            // Continue if notification fails
        }
        
        // Send Receipt Email
        $userEmail = $_SESSION['user_email'];
        $subject = "Membership Upgrade Receipt - TurfEase";
        $message = "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #fbbf24; margin-top: 0;'>Welcome to Gold!</h2>
                <p>Your membership has been successfully upgraded. Enjoy your exclusive benefits.</p>
                
                <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Plan</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'>Gold Membership</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Valid Until</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . formatDate($expiryDate) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Amount Paid</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee; font-weight: bold;'>" . formatCurrency($amount) . "</td>
                    </tr>
                </table>
                
                <p>Thank you for choosing TurfEase!</p>
                <p style='font-size: 12px; color: #999; margin-top: 30px;'>This is an automated email. Please do not reply.</p>
            </div>
        </body>
        </html>";
        
        sendEmail($userEmail, $subject, $message);
        
        $pdo->commit();
        
        // Update session only after successful commit
        $_SESSION['membership_tier'] = 'gold';
        $_SESSION['membership_expiry'] = $expiryDate;
        $_SESSION['loyalty_points'] += $pointsEarned;
        
        setFlash('success', "Membership upgraded successfully! You earned $pointsEarned loyalty points.");
        redirect('dashboard.php');

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        setFlash('error', 'Transaction failed: ' . $e->getMessage());
        redirect("membership.php");
    }
} else {
    redirect('index.php');
}