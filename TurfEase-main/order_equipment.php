<?php
require_once 'includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlash('error', 'Invalid request.');
        redirect('index.php');
    }

    $equipmentId = intval($_POST['equipment_id']);
    $orderType = sanitize($_POST['order_type']); // 'buy' or 'rent'
    $quantity = intval($_POST['quantity']);
    $pdo = getDBConnection();

    // Fetch item details
    $stmt = $pdo->prepare("SELECT * FROM equipment WHERE id = ?");
    $stmt->execute([$equipmentId]);
    $item = $stmt->fetch();

    if (!$item) {
        setFlash('error', 'Item not found.');
        redirect('index.php');
    }

    if ($quantity > $item['stock_quantity']) {
        setFlash('error', 'Not enough stock available.');
        redirect("shop_item.php?id=$equipmentId");
    }

    $totalAmount = 0;
    $rentStart = null;
    $rentEnd = null;

    if ($orderType === 'buy') {
        $totalAmount = $item['buy_price'] * $quantity;
    } elseif ($orderType === 'rent') {
        if (empty($_POST['rent_start_date']) || empty($_POST['rent_end_date'])) {
            setFlash('error', 'Please select rental dates.');
            redirect("shop_item.php?id=$equipmentId&mode=rent");
        }

        $rentStart = sanitize($_POST['rent_start_date']);
        $rentEnd = sanitize($_POST['rent_end_date']);
        
        $start = new DateTime($rentStart);
        $end = new DateTime($rentEnd);
        $days = $end->diff($start)->days + 1;
        
        if ($days <= 0) {
            setFlash('error', 'Invalid date range.');
            redirect("shop_item.php?id=$equipmentId&mode=rent");
        }
        
        $totalAmount = $item['rent_price_per_day'] * $quantity * $days;
    }

    // Create Order
    $stmt = $pdo->prepare("INSERT INTO equipment_orders (user_id, equipment_id, order_type, quantity, rent_start_date, rent_end_date, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $equipmentId, $orderType, $quantity, $rentStart, $rentEnd, $totalAmount]);

    // Update Stock
    $stmt = $pdo->prepare("UPDATE equipment SET stock_quantity = stock_quantity - ? WHERE id = ?");
    $stmt->execute([$quantity, $equipmentId]);
    
    try {
        // Notify User
        createNotification($_SESSION['user_id'], "Order placed: {$item['name']} (x$quantity). Status: Pending.");

        // Notify Admin (Single)
        $adminId = $pdo->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1")->fetchColumn();
        if ($adminId) {
            createNotification($adminId, "New order: {$item['name']} (x$quantity) by " . $_SESSION['user_name']);
        }
    } catch (Exception $e) {
        // Continue
    }
    
    // Send Order Confirmation Email
    $userEmail = $_SESSION['user_email'];
    $subject = "Order Confirmation - TurfEase";
    $message = "
    <html>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
            <h2 style='color: #39FF14; margin-top: 0;'>Order Received!</h2>
            <p>Your equipment order has been placed successfully.</p>
            
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <tr>
                    <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Item</strong></td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['name']} (x$quantity)</td>
                </tr>
                <tr>
                    <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Type</strong></td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee;'>" . ucfirst($orderType) . "</td>
                </tr>
                <tr>
                    <td style='padding: 10px; border-bottom: 1px solid #eee;'><strong>Total Amount</strong></td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; font-weight: bold;'>" . formatCurrency($totalAmount) . "</td>
                </tr>
            </table>
            
            <p>We will notify you when your order is ready.</p>
            <p style='font-size: 12px; color: #999; margin-top: 30px;'>This is an automated email. Please do not reply.</p>
        </div>
    </body>
    </html>";
    
    sendEmail($userEmail, $subject, $message);

    setFlash('success', 'Order placed successfully!');
    redirect('dashboard.php?tab=orders');
}