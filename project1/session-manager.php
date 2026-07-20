<?php 

session_start();

if($_SESSION["role"] != 'Manager' and $_SESSION["loggedIn"] != true){
    header("Location: login.php");
    exit();
}


?>