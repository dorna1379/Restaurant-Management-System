<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["quantities"])) {
        foreach ($_POST["quantities"] as $id => $qty) {
            $_SESSION["cart"][$id]["quantity"] = max(1, (int)$qty);
        }
    }

    if (isset($_POST["remove"])) {
        foreach ($_POST["remove"] as $id) {
            unset($_SESSION["cart"][$id]);
        }
    }
}

header("Location: view-cart.php");
exit;
?>
