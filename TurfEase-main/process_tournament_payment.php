<?php
require_once 'includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlash('error', 'Invalid request.');
        redirect('dashboard.php');
    }

    $regId = intval($_POST['registration_id']);
    $pdo = getDBConnection();

    try {
        $pdo->beginTransaction();
        
        // Verify registration
        $stmt = $pdo->prepare("
            SELECT tr.*, t.name as tournament_name, t.entry_fee 
            FROM tournament_registrations tr 
            JOIN tournaments t ON tr.tournament_id = t.id 
            WHERE tr.id = ? AND tr.user_id = ? AND tr.payment_status = 'approved'
        ");
        $stmt->execute([$regId, $_SESSION['user_id']]);
        $reg = $stmt->fetch();

        if (!$reg) {
            throw new Exception('Invalid registration or already paid.');
        }

        // Update status to paid
        $stmt = $pdo->prepare("UPDATE tournament_registrations SET payment_status = 'paid' WHERE id = ?");
        $stmt->execute([$regId]);
        
        try {
            // Create Notification
            createNotification($_SESSION['user_id'], "Payment successful! Your team is confirmed for " . $reg['tournament_name']);
            
            // Notify Admin (Single)
            $adminId = $pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetchColumn();
            if ($adminId) {
                createNotification($adminId, "Tournament payment received: {$reg['team_name']} for {$reg['tournament_name']}");
            }
        } catch (Exception $e) {
            // Continue
        }
        
        // Send Receipt Email
        $userEmail = $_SESSION['user_email'];
        $subject = "Tournament Registration Confirmed - TurfEase";
        $message = "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #39FF14; margin-top: 0;'>Registration Confirmed!</h2>
                <p>Payment received for <strong>{$reg['tournament_name']}</strong>.</p>
                <p>Team: <strong>{$reg['team_name']}</strong></p>
                <p>Amount Paid: <strong>" . formatCurrency($reg['entry_fee']) . "</strong></p>
                <p>Good luck for the tournament!</p>
            </div>
        </body>
        </html>";
        
        sendEmail($userEmail, $subject, $message);
        
        $pdo->commit();
        setFlash('success', "Payment successful! Registration complete.");
        redirect('dashboard.php');

    } catch (Exception $e) {
        $pdo->rollBack();
        setFlash('error', $e->getMessage());
        redirect("dashboard.php");
    }
} else {
    redirect('index.php');
}