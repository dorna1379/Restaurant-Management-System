<?php 
include 'connect.php';
$id = $_GET["id"];

$sql = "SELECT rest_id from users where user_id = '$id'";
$result = mysqli_query($conn,$sql);
if (mysqli_num_rows($result)==1){
    $row = mysqli_fetch_assoc($result);
    $rest_id = $row["rest_id"];
    
}
$sql = "UPDATE restaurants SET has_manager = 'no' WHERE rest_id = '$rest_id'";
if (mysqli_query($conn, $sql)) {
    echo "restaurant $rest_id is not taken anymore.";
    $sql = "DELETE from users where user_id = '$id'";
if(mysqli_query($conn,$sql)){
    echo"<script>alert('User is deleted')</script>";
}
header("Location:manage-users.php");

}


?>