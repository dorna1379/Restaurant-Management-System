<?php
include 'connect.php';

$id = $_GET["id"];

// Step 1: Delete related products
$sql = "DELETE FROM products WHERE restaurant_id = '$id'";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Products of restaurant are deleted');</script>";

    // Step 2: Delete the restaurant itself
    $sql = "DELETE FROM restaurants WHERE rest_id = '$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Restaurant is deleted');</script>";

        // Use JavaScript redirect instead of header (to avoid header errors)
        echo "<script>window.location.href='admin-panel.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to delete restaurant');</script>";
    }

} else {
    echo "<script>alert('Failed to delete products');</script>";
}
?>
