<?php
include 'connect.php';

$id = $_GET["id"];

$sql = "DELETE FROM products WHERE prod_id = '$id'";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Product is deleted');</script>";
    echo "<script>window.location.href='manager-panel.php';</script>";
    exit();
} else {
    echo "<script>alert('Failed to delete product');</script>";
}
?>
