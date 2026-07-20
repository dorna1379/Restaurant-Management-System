
<?php
include 'connect.php';
include 'session-customer.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit-order"])) {
    $prod_id = $_POST["prod_id"];
    $user_id = $_SESSION["user_id"];
    $order_date = $_POST["order_date"];
    $total = $_POST["total"];
    $order_status = 'Pending';

    // Insert order into 'orders' table
    //	ordering_id	cart_id	order_status	order_date	prod_id	user_id	tota
    $sql = "INSERT INTO orders (cart_id, order_status, order_date, prod_id, user_id, total)
            VALUES (NULL, '$order_status', '$order_date', '$prod_id', '$user_id', '$total')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Order placed successfully!";
    } else {
        $msg = "Order failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <div class="card bg-secondary">
        <div class="card-body">
            <h3>Order Product</h3>
            <?php if (isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
            <form method="POST" action="customer-create-order.php">
                <input type="hidden" name="prod_id" value="<?php echo $_GET['prod_id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label">Order Date:</label>
                    <input type="date" name="order_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity:</label>
                    <input type="number" name="total" class="form-control" min="1" value="1" required>
                </div>

                <button type="submit" name="submit-order" class="btn btn-light">Place Order</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
