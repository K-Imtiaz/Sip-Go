<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];

if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$cancel_id, $user_id]);
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$stmt2 = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt2->execute([$user_id]);
$orders = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Sip & Go</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .eta-badge { background-color: #3498db; color: white; padding: 3px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: bold; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.6; } 100% { opacity: 1; } }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h2>Dashboard</h2>
        
        <div style="background: var(--alt-bg); padding: 20px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 30px;">
            <h3>Hello, <?= htmlspecialchars($user['name']) ?> 👋</h3>
            <p><strong>Current Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
        </div>

        <h3>Your Recent Orders</h3>
        <?php if (count($orders) > 0): ?>
            <div style="overflow-x:auto;">
                <table class="table" style="width: 100%; text-align: left; border-collapse: collapse;">
                    <tr>
                        <th style="padding: 10px;">Order ID</th>
                        <th style="padding: 10px;">Product</th>
                        <th style="padding: 10px;">Status</th>
                        <th style="padding: 10px;">Action</th>
                    </tr>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="padding: 10px; border-bottom: 1px solid var(--border-color);">#<?= $order['id'] ?></td>
                        <td style="padding: 10px; border-bottom: 1px solid var(--border-color);"><?= htmlspecialchars($order['product_name']) ?></td>
                        <td style="padding: 10px; border-bottom: 1px solid var(--border-color);">
                            <?php if($order['status'] == 'Pending'): ?>
                                <span class="eta-badge">🛵 Arriving in ~15 mins</span>
                            <?php else: ?>
                                <?= htmlspecialchars($order['status']) ?>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid var(--border-color);">
                            <a href="dashboard.php?cancel_id=<?= $order['id'] ?>" style="color: #e74c3c; font-weight:bold; text-decoration: none;">Cancel</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php else: ?>
            <p>You haven't placed any orders yet. <a href="menu.php" style="color: #3498db;">Go to menu</a></p>
        <?php endif; ?>
    </div>
</body>
</html>