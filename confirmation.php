<?php
require 'db.php'; // Database connection
session_start();

// Security: Redirect if not logged in or if order ID is missing
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) { 
    header("Location: dashboard.php"); 
    exit; 
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

try {
    // Fetch order details ensuring the order belongs to the logged-in user
    $stmt = $pdo->prepare("SELECT o.*, u.name, u.address, u.email 
                           FROM orders o 
                           JOIN users u ON o.user_id = u.id 
                           WHERE o.id = ? AND o.user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    // If order not found or doesn't belong to user, redirect
    if (!$order) { 
        header("Location: dashboard.php"); 
        exit; 
    }
} catch (PDOException $e) {
    die("❌ Error fetching order: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation | Sip & Go</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .receipt-box { background: #fff; color: #333; border: 1px solid #ddd; border-radius: 8px; padding: 30px; margin-top: 20px; }
        .receipt-detail { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .timer-box { background: #3498db; color: white; padding: 15px; border-radius: 8px; text-align: center; margin: 20px 0; font-size: 1.2rem; font-weight: bold; }
    </style>
    <script>
        // Delivery Countdown (15 minutes)
        window.onload = function() {
            let time = 15 * 60; 
            let timerDisplay = document.getElementById("eta-timer");
            setInterval(function() {
                let min = Math.floor(time / 60);
                let sec = time % 60;
                sec = sec < 10 ? "0" + sec : sec;
                timerDisplay.innerText = min + ":" + sec;
                if (time > 0) time--;
            }, 1000);
        };
    </script>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container" style="max-width: 600px;">
        <div class="receipt-box">
            <h2 style="color: #27ae60; text-align: center;">✅ Order Placed Successfully!</h2>
            <p>Thank you, <strong><?= htmlspecialchars($order['name']) ?></strong>. Your drinks are on the way.</p>
            
            <div class="timer-box">
                🛵 ETA: <span id="eta-timer">15:00</span>
            </div>
            
            <h3>Order Summary</h3>
            <div class="receipt-detail"><strong>Order ID:</strong> <span>#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span></div>
            <div class="receipt-detail"><strong>Items:</strong> <span><?= htmlspecialchars($order['product_name']) ?></span></div>
            <div class="receipt-detail"><strong>Payment:</strong> <span><?= htmlspecialchars($order['payment_method']) ?></span></div>
            <div class="receipt-detail"><strong>Delivering to:</strong> <span><?= htmlspecialchars($order['address']) ?></span></div>
            
            <div style="margin-top: 30px; text-align: center;">
                <a href="dashboard.php" class="btn" style="background: #2c3e50; width: 100%;">View Order History</a>
            </div>
        </div>
    </div>
</body>
</html>