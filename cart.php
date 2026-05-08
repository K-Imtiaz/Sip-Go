<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$cart_empty = empty($_SESSION['cart']);
$cart_total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | Sip & Go</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dark-mode-support">
    <?php include 'header.php'; ?>

    <div class="container" style="max-width: 800px;">
        <h2>🛒 Your Shopping Cart</h2>

        <?php if ($cart_empty): ?>
            <div style="background: var(--alt-bg); padding: 40px; text-align: center; border-radius: 8px; border: 1px solid var(--border-color);">
                <h3 style="color: #7f8c8d;">Your cart is empty!</h3>
                <p>Looks like you haven't added any drinks yet.</p>
                <a href="menu.php" class="btn" style="background-color: #3498db; margin-top: 15px;">Browse Menu</a>
            </div>
        <?php else: ?>
            <table class="table" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <tr>
                    <th style="padding: 12px; text-align: left;">Product</th>
                    <th style="padding: 12px; text-align: center;">Price</th>
                    <th style="padding: 12px; text-align: center;">Quantity</th>
                    <th style="padding: 12px; text-align: right;">Subtotal</th>
                    <th style="padding: 12px; text-align: center;">Action</th>
                </tr>
                
                <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                    <?php 
                        $subtotal = $item['price'] * $item['quantity'];
                        $cart_total += $subtotal;
                    ?>
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid var(--border-color);"><strong><?= htmlspecialchars($item['name']) ?></strong></td>
                        <td style="padding: 12px; text-align: center; border-bottom: 1px solid var(--border-color);">£<?= number_format($item['price'], 2) ?></td>
                        <td style="padding: 12px; text-align: center; border-bottom: 1px solid var(--border-color);"><?= $item['quantity'] ?></td>
                        <td style="padding: 12px; text-align: right; border-bottom: 1px solid var(--border-color); font-weight: bold;">£<?= number_format($subtotal, 2) ?></td>
                        <td style="padding: 12px; text-align: center; border-bottom: 1px solid var(--border-color);">
                            <a href="cart_action.php?action=remove&index=<?= $index ?>" style="color: #e74c3c; text-decoration: none; font-weight: bold;">❌ Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div style="background: var(--alt-bg); padding: 20px; border-radius: 8px; border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 1.2rem; font-weight: bold;">Cart Subtotal: <span style="color: #27ae60;">£<?= number_format($cart_total, 2) ?></span></span>
                <a href="checkout.php" class="btn" style="background-color: #27ae60; font-size: 1.1rem; padding: 12px 25px;">Proceed to Checkout ➡️</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>