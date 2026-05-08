<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Calculate total items in cart dynamically
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<script>
    if (localStorage.getItem('theme') === 'dark') { document.documentElement.classList.add('dark-mode'); }
    function toggleTheme() {
        document.documentElement.classList.toggle('dark-mode');
        if (document.documentElement.classList.contains('dark-mode')) { localStorage.setItem('theme', 'dark'); } 
        else { localStorage.setItem('theme', 'light'); }
    }
</script>

<header>
    <div class="logo" style="font-size: 1.5rem; font-weight: bold; letter-spacing: 1px;">Sip & Go</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="cart.php">🛒 Cart <?php if($cart_count > 0) echo "<span style='background: #e74c3c; color: white; border-radius: 50%; padding: 2px 7px; font-size: 0.8rem; margin-left: 3px;'>$cart_count</span>"; ?></a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login / Register</a>
        <?php endif; ?>
        
        <button class="theme-btn" onclick="toggleTheme()">🌗 Theme</button>
    </nav>
</header>