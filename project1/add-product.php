<?php 
include 'session-admin.php'; // First to prevent unauthorized access
include 'manager-nav.php';     // Then load UI
include("connect.php");
?>
<?PHP

if (isset($_POST["add-new-prod-submit"])) {
    $name = $_POST["name"];  // ✅ Corrected name
    $type = $_POST["type"];
    $price = $_POST["product-price"];
    $info = $_POST["description"];
    $quantity = $_POST["quantity"];


    if ($_FILES["prod-photo"]["error"] == 0) {
        $image = "prods/" . basename($_FILES["prod-photo"]["name"]);
        move_uploaded_file($_FILES["prod-photo"]["tmp_name"], $image);
    } else {
        $image = "";
    }

    // ✅ Get restaurant_id
    $user_id = $_SESSION["user_id"];
    $rest_query = "SELECT rest_id FROM users WHERE user_id = '$user_id'";
    $rest_result = mysqli_query($conn, $rest_query);
    $rest_id = mysqli_fetch_assoc($rest_result)['rest_id'];
    // ✅ Include restaurant_id in insert
    echo "INSERT INTO products(name, type, price, quantity, image, restaurant_id)
            VALUES ('$name', '$type', '$price', '$quantity', '$image', '$rest_id')";
    $sql = "INSERT INTO products(name, type, price, quantity, image, restaurant_id)
            VALUES ('$name', '$type', '$price', '$quantity', '$image', '$rest_id')";
            if (mysqli_query($conn, $sql)) {
                $msg = $name . " added successfully.";
            } else {
                $msg = "Adding a product failed: " . mysqli_error($conn);
            }
        }
        
        ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       body {
    background: radial-gradient(circle, rgba(13, 66, 30, 0.9), rgba(0, 40, 15, 0.9));
    color: white;
    min-height: 100vh;
    padding-top: 100px; /* 👈 Pushes the content below the fixed navbar */
}

.form-container {
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
    max-width: 500px;
    margin: 0 auto;
}

.btn-green {
    background-color: #28a745;
    color: white;
}

.btn-green:hover {
    background-color: #218838;
}

.btn-add-file {
    background-color: #ffc107;
    color: black;
    width: 100%;
}

.btn-add-file:hover {
    background-color: #e0a800;
}

.hidden-file-input {
    display: none;
}

    </style>
</head>


<body class="d-flex flex-column min-vh-100">


    <main class="pt-5 mt-5">
    <div class="row">
        <div class="col-2"></div>
        <div class="col-8">
            
    <div class="form-container">
        <h2>Add products</h2>
        <form action="add-product.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">product Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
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

        
        
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        
        </body>
        </html>