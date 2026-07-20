<?php
session_start();
include 'connect.php';

if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
    echo "Cart is empty.";
    exit;
}

$user_id = $_SESSION["user_id"];  // Ensure user is logged in
$cart = $_SESSION["cart"];
$order_date = date("Y-m-d");
$order_status = "pending";


foreach ($cart as $prod_id => $item) {
    $quantity = $item["quantity"];
    
    $sql = "INSERT INTO orders (order_status, order_date, prod_id, user_id, total) 
            VALUES ('$order_status', '$order_date', '$prod_id', '$user_id', '$quantity')";
    
    if (!mysqli_query($conn, $sql)) {
        echo "Error placing order: " . mysqli_error($conn);
        exit;
    }
}

// Clear cart after successful checkout
unset($_SESSION["cart"]);

header("Location: order-success.php");
exit;
?>
