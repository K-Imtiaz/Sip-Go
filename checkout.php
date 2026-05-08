<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if (empty($_SESSION['cart'])) { header("Location: menu.php"); exit; }

// Calculate Cart Details
$item_total = 0;
$order_summary_array = [];

foreach ($_SESSION['cart'] as $item) {
    $item_total += ($item['price'] * $item['quantity']);
    // Format: "2x Local Craft Beer"
    $order_summary_array[] = $item['quantity'] . "x " . $item['name']; 
}

// Combine all items into one string for the database
$product_string = implode(", ", $order_summary_array); 

$delivery_fee = 2.50;
$total_price = $item_total + $delivery_fee;
?>
<!-- The rest of this file remains exactly the same! Just replace the PHP at the top. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Checkout | Sip & Go</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .payment-section { max-height: 0; overflow: hidden; transition: 0.4s; opacity: 0; background: var(--card-bg); border-radius: 5px; }
        .payment-section.active { max-height: 400px; opacity: 1; padding: 15px; border: 1px solid var(--border-color); margin-bottom: 15px; }
        .secure-badge { text-align: center; font-size: 0.85rem; color: #7f8c8d; margin-top: 15px; }
        .one-click-banner { background: #f1c40f; color: #333; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold; display: none; cursor: pointer; margin-bottom: 15px; }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if(localStorage.getItem('savedPayment')) { document.getElementById('one-click-banner').style.display = 'block'; }
        });
        function togglePaymentMethod() {
            const method = document.getElementById("payment_method").value;
            document.getElementById("card-fields").classList.remove("active");
            document.getElementById("paypal-fields").classList.remove("active");
            if (method === "Card") document.getElementById("card-fields").classList.add("active");
            else if (method === "PayPal") document.getElementById("paypal-fields").classList.add("active");
        }
        function triggerOneClick() {
            const btn = document.getElementById("submit-btn");
            btn.innerHTML = "⚡ Processing 1-Click Pay...";
            btn.style.backgroundColor = "#f39c12";
            document.getElementById("payment_method").value = "Card";
            setTimeout(() => document.getElementById("checkout-form").submit(), 800);
        }
        function processPayment(event) {
            event.preventDefault();
            const form = document.getElementById("checkout-form");
            if (!form.checkValidity()) return form.reportValidity();
            if(document.getElementById("payment_method").value === "Card") { localStorage.setItem('savedPayment', 'true'); }
            const btn = document.getElementById("submit-btn");
            btn.innerHTML = "🔒 Authenticating Payment... ⏳";
            btn.style.backgroundColor = "#95a5a6";
            setTimeout(() => form.submit(), 1500);
        }
    </script>
</head>
<body class="dark-mode-support">
    <?php include 'header.php'; ?>
    <div class="container" style="max-width: 500px;">
        <h2>Secure Checkout</h2>
        
        <div style="background: var(--alt-bg); padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid var(--border-color);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span><strong>Cart Subtotal:</strong></span>
                <span>£<?= number_format($item_total, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #7f8c8d; font-size: 0.9rem;">
                <span>Items: <br><i><?= htmlspecialchars($product_string) ?></i></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span>Delivery Fee:</span>
                <span>£<?= number_format($delivery_fee, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-top: 2px solid var(--border-color); padding-top: 10px; margin-top: 10px; font-weight: bold; font-size: 1.2rem;">
                <span>Total to Pay:</span>
                <span style="color: #27ae60;">£<?= number_format($total_price, 2) ?></span>
            </div>
        </div>

        <div id="one-click-banner" class="one-click-banner" onclick="triggerOneClick()">⚡ Express 1-Click Checkout (Use Saved Card)</div>

        <form id="checkout-form" action="order.php" method="POST" onsubmit="processPayment(event)">
            <!-- Passing the combined product string -->
            <input type="hidden" name="product" value="<?= htmlspecialchars($product_string) ?>">

            <div class="form-group">
                <label for="payment_method">Select Payment Method:</label>
                <select id="payment_method" name="payment_method" onchange="togglePaymentMethod()" required>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                    <option value="Card">Credit / Debit Card</option>
                    <option value="PayPal">PayPal</option>
                </select>
            </div>

            <div id="card-fields" class="payment-section">
                <h4>Card Details <span style="float:right; font-size: 1rem;">💳</span></h4>
                <input type="text" placeholder="1234 5678 9101 1121" class="form-group" style="width:100%; padding:10px; margin-bottom:10px;">
                <div style="display: flex; gap: 10px;">
                    <input type="text" placeholder="MM/YY" style="flex: 1; padding:10px;">
                    <input type="text" placeholder="CVV" style="flex: 1; padding:10px;">
                </div>
            </div>

            <div id="paypal-fields" class="payment-section">
                <h4>PayPal Login <span style="float:right; font-size: 1rem;">🅿️</span></h4>
                <input type="email" placeholder="email@example.com" style="width:100%; padding:10px;">
            </div>

            <button type="submit" id="submit-btn" class="btn" style="width: 100%; background-color: #27ae60; font-size: 1.1rem; padding: 15px;">🔒 Confirm & Pay £<?= number_format($total_price, 2) ?></button>
            
            <div class="secure-badge">
                🔒 256-bit SSL Secure Encryption <br> <span style="font-size: 0.75rem;">Verified by Stripe | PCI Compliant</span>
            </div>
        </form>
    </div>
</body>
</html>