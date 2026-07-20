<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer | Browse RESTAURANT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<body class="d-flex flex-column min-vh-100">

    <?php
    include("customer-nav.php");
    include 'connect.php';
    //include 'session-customer-panel.php';

    ?>
    <main class="pt-5 mt-5">
        <br><br>

        <div class="row">
            <?php
            $restaurantID = intval($_GET["id"]);
            $sql = "SELECT * FROM products WHERE restaurant_id = $restaurantID AND quantity > 0";

            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) == 0) {
                echo "<p>No products found for this restaurant.</p>";
            }
            while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-sm-4  col-md-3 d-flex justify-content-center mb-5">
                    <div class="card" style="width: 18rem;">

                        <img src="<?php echo $row["image"]; ?>" class="card-img-top w-100" style="height: 200px; object-fit: cover;" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row["type"]; ?></h5>
                            <p class="card-text"><?php echo $row["description"]; ?></p>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><?php echo $row["price"]; ?></li>
                        </ul>
                        <div class="card-body">
                            <form method="post" action="add-to-cart.php">
                                <input type="hidden" name="prod_id" value="<?php echo $row['prod_id']; ?>">
                                <input type="hidden" name="name" value="<?php echo $row['type']; ?>">
                                <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                                <input type="number" name="quantity" value="1" min="1" class="form-control mb-2" required>
                                <button type="submit" class="btn btn-outline-dark w-100">Add to Cart</button>
                            </form>

                        </div>

                    </div>

                </div>
            <?php endwhile; ?>




        </div>


    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>

</html>