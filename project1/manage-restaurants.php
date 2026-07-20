<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Home</title>
  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>


<body class="d-flex flex-column min-vh-100">



<?php
include 'session-admin.php';
include 'connect.php';
include 'admin-nav.php';


$rest_sql = "SELECT * FROM restaurants";
if($rest_result = mysqli_query($conn, $rest_sql)){
  echo"done";
}

?>


<main class="pt-5 mt-5">
  <div class="container">
    <div class="row">
      <?php while ($rest_row = mysqli_fetch_assoc($rest_result)): ?>
      <div class="col-sm-4 col-md-3 d-flex justify-content-center mb-5">
        <div class="card" style="width: 18rem;">
          <img src="<?= $rest_row["logo"]; ?>" class="card-img-top w-100" style="height: 200px; object-fit: cover;" alt="Restaurant logo">
          <div class="card-body">
            <h5 class="card-title"><?= $rest_row["name"]; ?></h5>
            <p class="card-text"><?= $rest_row["location"]; ?></p>
            <button class="btn btn-outline-dark" onclick="location.href='update-restaurant.php?id=<?= $rest_row['rest_id']; ?>'">Update</button>
            <button class="btn btn-dark" onclick="location.href='delete-restaurant.php?id=<?= $rest_row['rest_id']; ?>'">Delete</button>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>