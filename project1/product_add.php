<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager | Add Products</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-vh-100">

<?php 
    include("manager-nav.php");
   // include("session-manager.php");

    ?>

<main class="pt-5 mt-5">
    <div class="row">
        <div class="col-2"></div>
        <div class="col-8">
            <div class="title mb-3 d-flex justify-content-center">
            <h1>Add New product</h1>
            </div>
            <form action="product_add.php" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="product-name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Type of product</label>
        <select class="form-select" name="type" required>
            <option value="drink">drink</option>
            <option value="meal">meal</option>
            <option value="shishe">shishe</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="product-price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" value="1" min="1" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Extra Information</label>
        <input type="text" name="description" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Photo</label>
        <input type="file" name="prod-photo" class="form-control" accept="image/*" required>
    </div>

    <div class="mb-3 text-center">
        <button type="submit" name="add-new-prod-submit" class="btn btn-dark btn-lg">Add New Product</button>
    </div>
</form>

        </div>
        <div class="col-2"></div>
    </div>
</main>
<?php
include 'connect.php';


if(isset($_POST["add-new-prod-submit"])) {
    $name = $_POST["product-name"];
    $type = $_POST["type"];
    $price = $_POST["product-price"];
    $info = $_POST["description"];
    $quantity = $_POST["quantity"];
    $user_id = $_SESSION["user_id"];

    // Get restaurant id
    $sql = "SELECT rest_id FROM users WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $rest_id = $row["rest_id"];
    } else {
        echo "Restaurant not found for this manager.";
        exit;
    }

    // Handle photo upload
    if (isset($_FILES["prod-photo"]) && $_FILES["prod-photo"]["error"] == 0) {
        $photo_name = basename($_FILES["prod-photo"]["name"]);
        $photo_path = "prods/" . $photo_name;
        move_uploaded_file($_FILES["prod-photo"]["tmp_name"], $photo_path);
    } else {
        echo "Error uploading photo.";
        exit;
    }

    // Insert product
    $insert_sql = "INSERT INTO products (name, price, description, image, restaurant_id, quantity, type) VALUES ('$name', '$price', '$info', '$photo_path', '$rest_id', '$quantity', '$type')";

    if (mysqli_query($conn, $insert_sql)) {
        // JS alert and redirect
        echo "<script>
                alert('Product added successfully');
                window.location.href = 'manager-panel.php';
              </script>";
        exit; // stop further processing so form doesn’t show again after redirect
    } else {
        echo "Database error: " . mysqli_error($conn);
    }



    $sql = "SELECT quantity from products where restaurant_id = '$rest_id'";
    $result = mysqli_query($conn,$sql);
    $till_now = 0 ;
    while ($row = mysqli_fetch_assoc($result)){
        $qnt = $row["quantity"];
        $till_now = $till_now + $qnt;
        
    }

   
}

?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>