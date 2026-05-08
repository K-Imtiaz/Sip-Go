<?php
session_start();

$action = $_GET['action'] ?? '';

if ($action === 'add') {
    $name = $_POST['product_name'];
    $price = (float)$_POST['product_price'];
    
    // Create cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check if item is already in cart, if so, increase quantity
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] === $name) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    
    // If not in cart, add it as a new item
    if (!$found) {
        $_SESSION['cart'][] = [
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
    }
    
    header("Location: menu.php?success=added");
    exit;
} 

elseif ($action === 'remove') {
    $index = $_GET['index'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        // Re-index the array to prevent gaps
        $_SESSION['cart'] = array_values($_SESSION['cart']); 
    }
    header("Location: cart.php");
    exit;
}
?>