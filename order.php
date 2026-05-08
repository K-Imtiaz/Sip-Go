<?php
// session_start() MUST be at the very top before any other code
session_start();

// Turn on error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db.php'; 

// Check 1: Security - Is the user logged in?
if (!isset($_SESSION['user_id'])) {
    die("❌ Error: You are not logged in. Session user_id is missing.");
}

// Check 2: Was the form submitted via POST?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Check 3: Did the form send the required data?
    if (isset($_POST['product'])) {
        $product_name = htmlspecialchars($_POST['product']);
        //$payment_method = htmlspecialchars($_POST['payment_method']);
        $user_id = $_SESSION['user_id'];
        
        try {
            // Attempt to insert into the database
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_name) VALUES (?, ?)");
            $stmt->execute([$user_id, $product_name]);
            
            $order_id = $pdo->lastInsertId();
            
            // CLEAR THE CART AFTER SUCCESSFUL ORDER!
            unset($_SESSION['cart']);
            
            // Redirect to confirmation with the new ID
            header("Location: confirmation.php?id=" . $order_id);
            exit;
            
        } catch (PDOException $e) {
            // Error handling for the 'Unknown column payment_method' issue
            die("❌ DATABASE ERROR: " . $e->getMessage() . "<br><br><b>Hint:</b> You must ensure the 'payment_method' column exists in your orders table!");
        }
    } else {
        die("❌ Error: The checkout form did not send the 'product' or 'payment_method' data.");
    }
} else {
    die("❌ Error: Access denied. Please submit the checkout form.");
}
?>