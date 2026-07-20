<?php
include("connect.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    echo "You must be logged in to see this page.";
    exit;
}

$user_id = intval($_SESSION["user_id"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer | Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<?php include("customer-nav.php"); ?>

<main class="pt-5 mt-5">
    <div class="container">
        <h2 class="text-center mb-4">My Orders</h2>
        <div class="table-responsive">
            <table class="table table-dark table-striped align-middle">
                <thead class="text-center">
                    <tr>
                        <th>Order ID</th>
                        <th>Restaurant ID</th>
                        <th>Product Type</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
              $sql = "SELECT 
              o.ordering_id, o.total, o.order_status, o.order_date,
              p.type, p.description, p.price, p.restaurant_id
          FROM orders o
          INNER JOIN products p ON o.prod_id = p.prod_id
          WHERE o.user_id = $user_id
          ORDER BY o.order_date DESC";

                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $total_price = $row['total'] * $row['price'];
                        echo "<tr class='text-center'>";
                        echo "<td>{$row['ordering_id']}</td>";
                        echo "<td>{$row['restaurant_id']}</td>";
                        echo "<td>{$row['type']}</td>";
                   ;
                        echo "<td>{$row['total']}</td>";
                        echo "<td>$" . number_format($total_price, 2) . "</td>";
                        echo "<td class='fw-bold text-" . ($row['order_status'] == 'pending' ? 'warning' : 'success') . "'>" . ucfirst($row['order_status']) . "</td>";

                        // Show Cancel button only if order is still pending
                        if ($row['order_status'] === 'pending') {
                            echo "<td><a href='cancel-reserve.php?id={$row['ordering_id']}' class='btn btn-outline-danger btn-sm'>Cancel</a></td>";
                        } else {
                            echo "<td><span class='text-muted'>Not allowed</span></td>";
                        }

                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center'>No orders found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
