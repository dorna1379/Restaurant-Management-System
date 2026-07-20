<?php




if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}




if (!isset($_SESSION["role"]) || !isset($_SESSION["loggedIn"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] !== 'Customer' || !$_SESSION["loggedIn"]) {
    header("Location: login.php");
    exit();
}
?>
