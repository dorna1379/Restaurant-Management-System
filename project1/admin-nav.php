<?php
include 'session-admin.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Navbar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-md admin-nav fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="admin-panel.php">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn%3AANd9GcQ99hr7IWehZf8f0Vj5P1INWEuKP7cW0Vz6hQ&usqp=CAU" alt="Avatar Logo" style="width:50px;" class="rounded-pill">

      <span class="logo-name">restaurant zone</span>
    </a>
        
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav w-100 d-flex justify-content-around">

        <li class="nav-item">
          <a class="nav-link" href="manage-restaurants.php">Manage Restaurants</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="add-restaurant.php">Add Restaurant</a>

          <li class="nav-item">
          <a class="nav-link" href="manage-users.php">Manage Users</a>

          <li class="nav-item">
          <a class="nav-link" href="add-user.php">Add User</a>
        </li>

    

        <li>
          <a class="btn btn-md d-none d-md-inline-block btn-dark" href="logout.php">Logout</a>
          <a class="d-md-none nav-link" href="logout.php">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
