<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prod_id = $_POST["prod_id"];
    $name = $_POST["name"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    // Initialize cart if not exists
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    // Check if product already in cart
    if (isset($_SESSION["cart"][$prod_id])) {
        $_SESSION["cart"][$prod_id]["quantity"] += $quantity;
    } else {
        $_SESSION["cart"][$prod_id] = [
            "name" => $name,
            "price" => $price,
            "quantity" => $quantity
        ];
    }

    header("Location: view-cart.php");
    exit;
}
?>
