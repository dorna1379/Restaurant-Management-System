<?php
session_start();
$cart = $_SESSION["cart"] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Customer | View Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <?php include("customer-nav.php"); ?>

    <main class="container pt-5 mt-5">
        <h2 class="mb-4">🛒 Your Shopping Cart</h2>

        <?php if (empty($cart)): ?>
            <div class="alert alert-info">Your cart is empty.</div>
        <?php else: ?>
            <form method="post" action="update-cart.php">
                <div class="row">
                    <?php $grandTotal = 0;
                    foreach ($cart as $id => $item):
                        $itemTotal = $item["price"] * $item["quantity"];
                        $grandTotal += $itemTotal;
                    ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $item["name"] ?></h5>
                                    <p class="card-text">Price: $<?= number_format($item["price"], 2) ?></p>
                                    <div class="mb-2">
                                        <label for="qty<?= $id ?>" class="form-label">Quantity:</label>
                                        <input type="number" id="qty<?= $id ?>" name="quantities[<?= $id ?>]" value="<?= $item["quantity"] ?>" min="1" class="form-control">
                                    </div>
                                    <p class="card-text">Total: $<?= number_format($itemTotal, 2) ?></p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove[]" value="<?= $id ?>" id="remove<?= $id ?>">
                                        <label class="form-check-label" for="remove<?= $id ?>">Remove</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <h4>Total: $<?= number_format($grandTotal, 2) ?></h4>
                    <button type="submit" class="btn btn-primary">Update Cart</button>
                </div>
                <div class="text-end mt-4">
                    <h4>Total: $<?= number_format($grandTotal, 2) ?></h4>
                    <button type="submit" formaction="checkout.php" class="btn btn-success btn-lg mt-2">Checkout</button>
                </div>

            </form>
        <?php endif; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>