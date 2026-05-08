<?php 
session_start(); 

// A professional, dynamic product database array
$products = [
   
    ["name" => "Premium Red Wine", "price" => 24.50, "img" => "https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?q=80&w=600"],
    ["name" => "Sparkling Cola", "price" => 2.99, "img" => "https://images.unsplash.com/photo-1622483767028-3f66f32aef97?q=80&w=600"],
    ["name" => "Fresh Orange Juice", "price" => 4.50, "img" => "https://images.unsplash.com/photo-1600271886742-f049cd451bba?q=80&w=600"],
    ["name" => "Cold Brew Iced Coffee", "price" => 3.75, "img" => "https://images.unsplash.com/photo-1517701604599-bb29b565090c?q=80&w=600"],
    ["name" => "Classic Gin & Tonic", "price" => 6.50, "img" => "https://images.unsplash.com/photo-1570598912132-0ba1dc952b7d?q=80&w=600"],
    ["name" => "Sparkling Mineral Water", "price" => 1.99, "img" => "https://images.unsplash.com/photo-1556881286-fc6915169721?q=80&w=600"],
    ["name" => "Cloudy Lemonade", "price" => 3.20, "img" => "https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?q=80&w=600"],
    
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu | Sip & Go</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dark-mode-support">
    <?php include 'header.php'; ?>

    <div class="container">
        <h2 style="text-align: center; margin-bottom: 10px;">Our Selection</h2>
        
        <?php if(isset($_GET['success']) && $_GET['success'] == 'added'): ?>
            <div style="background: #27ae60; color: white; padding: 10px; text-align: center; border-radius: 5px; margin-bottom: 20px;">
                ✅ Item added to your cart! <a href="cart.php" style="color: white; text-decoration: underline;">View Cart</a>
            </div>
        <?php endif; ?>

        <div class="product-grid">
            <?php foreach($products as $product): ?>
                <div class="product-card">
                    <img src="<?= $product['img'] ?>&auto=format&fit=crop" alt="<?= $product['name'] ?>">
                    <h3><?= $product['name'] ?></h3>
                    <p style="font-weight: bold; color: #27ae60;">£<?= number_format($product['price'], 2) ?></p>
                    
                    <!-- Form safely sends product data to the cart backend -->
                    <form action="cart_action.php?action=add" method="POST">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                        <input type="hidden" name="product_price" value="<?= $product['price'] ?>">
                        <button type="submit" class="btn" style="width: 100%;">Add to Cart 🛒</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>