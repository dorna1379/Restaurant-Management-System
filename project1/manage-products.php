<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>manager | Home</title>
  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>


<body class="d-flex flex-column min-vh-100">

<?php
include 'session-manager.php';
include 'connect.php';
include 'manager-nav.php';

$user_id = $_SESSION['user_id'];
$get_rest_sql = "SELECT rest_id FROM users WHERE user_id = '$user_id'";
$get_rest_result = mysqli_query($conn, $get_rest_sql);
$rest_id = mysqli_fetch_assoc($get_rest_result)['rest_id'];

$prod_sql = "SELECT * FROM products WHERE restaurant_id = '$rest_id'";
$prod_result = mysqli_query($conn, $prod_sql);
?>

<main class="pt-5 mt-5">
  <div class="container">
    <div class="row">
      <?php if (mysqli_num_rows($prod_result) > 0): ?>
        <?php while ($prod_row = mysqli_fetch_assoc($prod_result)): ?>
        <div class="col-sm-4 col-md-3 d-flex justify-content-center mb-5">
          <div class="card" style="width: 18rem;">
            <img src="<?= $prod_row["image"]; ?>" class="card-img-top w-100" style="height: 200px; object-fit: cover;" alt="product image">
            <div class="card-body">
              <h5 class="card-title"><?= $prod_row["name"]; ?></h5>
              <p class="card-text"><?= $prod_row["price"]; ?> $</p>
              <button class="btn btn-outline-dark" onclick="location.href='update-product.php?id=<?= $prod_row['prod_id']; ?>'">Update</button>
              <button class="btn btn-dark" onclick="location.href='delete-product.php?id=<?= $prod_row['prod_id']; ?>'">Delete</button>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="text-center mt-5"><h3>No products found.</h3></div>
      <?php endif; ?>
    </div>
  </div>
</main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>