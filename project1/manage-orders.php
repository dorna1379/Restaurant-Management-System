<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer | Ordering</title>
    <link rel="stylesheet" href="./CSS/home-page.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-vh-100">

<?php
include 'session-manager.php';
include 'connect.php';
include 'manager-nav.php';

// Handle status update form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // Debugging output
    echo "Order ID: " . htmlspecialchars($order_id) . "<br>";
    echo "New Status: " . htmlspecialchars($new_status) . "<br>";

    // Use prepared statement to prevent SQL injection
    $update_sql = "UPDATE orders SET order_status = ? WHERE ordering_id = ?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
    $success = mysqli_stmt_execute($stmt);

    if ($success && mysqli_affected_rows($conn) > 0) {
        echo "<div class='alert alert-success'>Status updated successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error updating status: " . mysqli_error($conn) . "</div>";
        // Additional debug: Check if the order_id exists
        $check_sql = "SELECT ordering_id FROM orders WHERE ordering_id = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "i", $order_id);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        if (mysqli_stmt_num_rows($check_stmt) == 0) {
            echo "<div class='alert alert-warning'>No order found with ID: " . htmlspecialchars($order_id) . "</div>";
        }
        mysqli_stmt_close($check_stmt);
    }
    mysqli_stmt_close($stmt);
}
?>
<main class="pt-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 pt-5 d-flex justify-content-center">
                <div class="table-responsive">
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>Ordering ID</th>
                                <th>Restaurant ID</th>
                                <th>Product Type</th>
                                <th>Total Price</th>
                                <th>Cancel</th>
                                <th>Status</th>
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $manager_id = $_SESSION['user_id'];
                            $sql = "
                                SELECT o.ordering_id, p.restaurant_id, p.type, o.total, o.order_status
                                FROM orders o
                                JOIN products p ON o.prod_id = p.prod_id
                                JOIN restaurants r ON p.restaurant_id = r.rest_id
                                WHERE r.user_id = $manager_id
                            ";
                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row["ordering_id"]; ?></td>
                                        <td><?php echo $row["restaurant_id"]; ?></td>
                                        <td><?php echo $row["type"]; ?></td>
                                        <td>$<?php echo number_format($row["total"], 2); ?></td>
                                        <td>
                                            <a href='cancel-reserve.php?id=<?php echo $row['ordering_id']; ?>' class='btn btn-outline-danger btn-sm'>
                                                Cancel
                                            </a>
                                        </td>
                                        <td>
                                            <form method='POST' action='manage-orders.php'>
                                                <input type='hidden' name='order_id' value='<?php echo $row['ordering_id']; ?>'>
                                                <select name='status' class='form-select'>
                                                    <option value='Pending' <?php echo $row["order_status"] == "Pending" ? "selected" : ""; ?>>Pending</option>
                                                    <option value='Preparing' <?php echo $row["order_status"] == "Preparing" ? "selected" : ""; ?>>Preparing</option>
                                                    <option value='Shipped' <?php echo $row["order_status"] == "Shipped" ? "selected" : ""; ?>>Shipped</option>
                                                    <option value='Delivered' <?php echo $row["order_status"] == "Delivered" ? "selected" : ""; ?>>Delivered</option>
                                                </select>
                                        </td>
                                        <td>
                                            <button type='submit' name='update_status' class='btn btn-outline-light btn-sm'>
                                                Save
                                            </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No orders found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

</body>

</html>