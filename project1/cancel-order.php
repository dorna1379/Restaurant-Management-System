<?php 
include 'connect.php';
$id = $_GET["id"];

    $sql = "SELECT * from orders where ordering_id = '$id';";
    $result = mysqli_query($conn,$sql);
    while($row = mysqli_fetch_assoc($result)){
        $productID = $row["prod_id"]; 
    }
    $sql = "SELECT * from products where prod_id = '$productID';";
    $result = mysqli_query($conn,$sql);
    while($row = mysqli_fetch_assoc($result)){
        $quantity = $row["quantity"];
    }

    $qnt = $quantity+1;
    $sql = "UPDATE products SET quantity = '$qnt' WHERE prod_id = '$prodID'";
    if(mysqli_query($conn,$sql)){
        $sql = "DELETE from orders where ordering_id = '$id'";
    if(mysqli_query($conn,$sql)){
        echo"<script>alert('order is canceled')</script>";
        header("Location:customer-booking.php");}
    
    }




?>