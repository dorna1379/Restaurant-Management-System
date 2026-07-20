<?php
include("connect.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    echo "Unauthorized access.";
    exit;
}

$user_id = $_SESSION["user_id"];
$order_id = intval($_GET["id"]);

$sql = "UPDATE orders SET order_status = 'cancelled' WHERE odering_id = $order_id AND user_id = $user_id AND order_status = 'pending'";

if (mysqli_query($conn, $sql)) {
    header("Location: manage-orders.php");
    exit;
} else {
    echo "Failed to cancel order: " . mysqli_error($conn);
}
?>
