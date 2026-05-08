<?php 
session_start(); 

// DYNAMIC ARRAY: Manage all your app links here!
$app_pages = [
    "Home" => "index.php",
    "Categories" => "menu.php",
    "Product Details" => "menu.php", 
    "Cart" => "cart.php", // <-- Updated to point to your new cart system!
    "Checkout" => "checkout.php", 
    "Order Tracking" => "dashboard.php",
    "Profile" => "dashboard.php",
    "Offers" => "#offers", // Scrolls to the offers section on this page
    "Support" => "#" // Placeholder for a future support page
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sip & Go | Drinks Delivery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dark-mode-support">
    <?php include 'header.php'; ?>

    <div class="container">
        <!-- Vibrant Hero Section -->
        <div class="hero" style="
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1551024709-8f23befc6f87?q=80&w=1200&auto=format&fit=crop'); 
            background-size: cover; 
            background-position: center; 
            color: white; 
            padding: 6rem 2rem; 
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            margin-bottom: 3rem;">
            
            <h1 style="font-size: 3rem; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.6);">Door-to-Door Drinks Delivery</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.6);">From premium spirits to fresh sodas, delivered straight to your door in minutes.</p>
            
            <a href="menu.php" class="btn" style="font-size: 1.1rem; padding: 12px 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">Browse Our Menu</a>
        </div>

        <!-- Promotions Section -->
        <h2 id="offers" style="text-align: center; margin-bottom: 30px; font-size: 2rem;">Special Offers & Rewards</h2>
        <div class="promo-grid">
            <div class="promo-card">
                <h3>🍹 Happy Hour</h3>
                <p>Get <strong>20% off</strong> all cocktails and spirits between 5 PM and 8 PM daily.</p>
            </div>
            <div class="promo-card">
                <h3>🍻 Buy 2 Get 1 Free</h3>
                <p>Mix and match selected craft beers and ciders. The cheapest item is completely free!</p>
            </div>
            <div class="promo-card">
                <h3>🎁 First Order Discount</h3>
                <p>New here? Enjoy <strong>15% off</strong> your first delivery with the code <strong>WELCOME15</strong>.</p>
            </div>
            <div class="promo-card">
                <h3>⭐ Loyalty Points</h3>
                <p>Earn 1 point for every £1 spent. Redeem 100 points for £5 off your next order.</p>
            </div>
            <div class="promo-card">
                <h3>🤝 Referral Rewards</h3>
                <p>Give £10, Get £10! Share your unique link with a friend and you both win.</p>
            </div>
            <div class="promo-card">
                <h3>❄️ Seasonal Offers</h3>
                <p>Warm up with our Winter specials. Hot spiced ciders and mulled wine available now.</p>
            </div>
        </div>

        <hr style="border: 0; height: 1px; background: var(--border-color); margin: 40px 0;">

        <!-- Dynamic App Directory Section -->
        <h2 style="text-align: center; margin-bottom: 20px;">Explore Our App</h2>
        <div class="app-links-grid">
            <?php foreach($app_pages as $page_name => $page_url): ?>
                <a href="<?= htmlspecialchars($page_url) ?>" class="app-link-card">
                    <?= htmlspecialchars($page_name) ?> <span>&rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
        <br><br>
    </div>

    <footer>
        <p>&copy; 2026 Sip & Go Drinks Delivery.</p>
    </footer>
</body>
</html>