<?php
require_once 'includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlash('error', 'Invalid request.');
        redirect('turfs.php');
    }

    $turfId = intval($_POST['turf_id']);
    $slotIds = isset($_POST['slot_ids']) && is_array($_POST['slot_ids']) ? $_POST['slot_ids'] : [];
    $bookingDate = sanitize($_POST['booking_date']);
    $paymentMethod = 'Online';
    
    if (empty($slotIds)) {
        setFlash('error', 'No slots selected.');
        redirect("book.php?turf=$turfId&date=$bookingDate");
    }
    
    $pdo = getDBConnection();
    $turf = getTurfById($turfId);

    try {
        $pdo->beginTransaction();
        $bookedCount = 0;
        $totalTransactionAmount = 0;

        foreach ($slotIds as $sid) {
            $slotId = intval($sid);
            
            // Check availability
            $stmt = $pdo->prepare("SELECT * FROM time_slots WHERE id = ? AND is_booked = 0");
            $stmt->execute([$slotId]);
            $slot = $stmt->fetch();
            
            if (!$slot) {
                throw new Exception('One or more selected slots are no longer available.');
            }

            // Calculate Price
            $pricing = calculateDynamicPrice($turf['price_per_hour'], $bookingDate, $slot['start_time'], $_SESSION['membership_tier'] ?? 'standard');
            $totalAmount = $pricing['total'];
            $totalTransactionAmount += $totalAmount;

            // Create booking
            $stmt = $pdo->prepare("
                INSERT INTO bookings (user_id, turf_id, slot_id, booking_date, start_time, end_time, total_amount, status, payment_status, payment_method, transaction_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed', 'paid', ?, ?)
            ");
            $transactionId = 'TXN' . strtoupper(uniqid());
            $stmt->execute([
                $_SESSION['user_id'],
                $turfId,
                $slotId,
                $bookingDate,
                $slot['start_time'],
                $slot['end_time'],
                $totalAmount,
                $paymentMethod,
                $transactionId
            ]);
            
            // Mark slot
            $stmt = $pdo->prepare("UPDATE time_slots SET is_booked = 1 WHERE id = ?");
            $stmt->execute([$slotId]);
            $bookedCount++;
        }
        
        // Award Loyalty Points (1 point per ₹100)
        $pointsEarned = floor($totalTransactionAmount / 100);
        $stmt = $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points + ? WHERE id = ?");
        $stmt->execute([$pointsEarned, $_SESSION['user_id']]);
        $_SESSION['loyalty_points'] += $pointsEarned;
        
        try {
            // Create Notification
            createNotification($_SESSION['user_id'], "Booking confirmed for " . formatDate($bookingDate) . "! You earned $pointsEarned loyalty points.");
            
            // Notify Admin (Single)
            $adminId = $pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetchColumn();
            if ($adminId) {
                createNotification($adminId, "New booking: {$turf['name']} on " . formatDate($bookingDate)); 
            }
        } catch (Exception $e) {
            // Continue
        }
        
        // Send Receipt Email
        $userEmail = $_SESSION['user_email'];
        $subject = "Booking Receipt - TurfEase";
        $message = "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #39FF14; margin-top: 0;'>Booking Confirmed!</h2>
                <p>Thank you for booking with TurfEase. Here are your booking details:</p>
                
                <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Turf</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$turf['name']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Date</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . formatDate($bookingDate) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Slots Booked</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'>$bookedCount</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Total Amount</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee; font-weight: bold;'>" . formatCurrency($totalTransactionAmount) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Transaction ID</strong></td>
                        <td style='padding: 10px; border-bottom: 1px solid #eee;'>$transactionId</td>
                    </tr>
                </table>
                
                <p>We look forward to seeing you on the field!</p>
                <p style='font-size: 12px; color: #999; margin-top: 30px;'>This is an automated email. Please do not reply.</p>
            </div>
        </body>
        </html>";
        
        sendEmail($userEmail, $subject, $message);
        
        $pdo->commit();
        setFlash('success', "Booking confirmed! You earned $pointsEarned loyalty points.");
        redirect('dashboard.php?tab=bookings');

    } catch (Exception $e) {
        $pdo->rollBack();
        setFlash('error', $e->getMessage());
        redirect("book.php?turf=$turfId");
    }
} else {
    redirect('index.php');
}