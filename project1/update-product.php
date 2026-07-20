<?php
include 'connect.php';
$id = $_GET["id"];
$sql = "SELECT * FROM products WHERE prod_id = '$id'";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $oldtype = $row['type'];
    $olddescription = $row['description'];
    $oldprice = $row['price'];
    $oldrestaurant_id = $row['restaurant_id'];
}

if (isset($_POST["update-product"])) {
    $type = $_POST["prod-type"];
    $description = $_POST["prod-description"];
    $price = $_POST["prod-price"];
    $rest_id = $_POST["rest-id"];
    $upid = $_POST["id"];

    if ($_FILES["prod-photo"]["error"] == 0) {
        $photo = "prodS/" . basename($_FILES["prod-photo"]["name"]);
        move_uploaded_file($_FILES["prod-photo"]["tmp_name"], $photo);
    }

    $sql = "UPDATE products SET type = '$type', description = '$description', price = '$price', image = '$photo', restaurant_id = '$rest_id' WHERE prod_id = $upid";
    if (mysqli_query($conn, $sql)) {
        header("Location:manager-panel.php");
        exit();
    } else {
        echo "<script>alert('Error with updating product!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager | Update Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<?php include("manager-nav.php"); include 'session-manager.php'; ?>

<main class="pt-5 mt-5">
<div class="row">
    <div class="col-2"></div>
    <div class="col-8">
        <div class="title mb-3 d-flex justify-content-center">
            <h1>Update Product</h1>
        </div>
        <form action="update-product.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" value="<?php echo $id; ?>" name="id">

            <div class="mb-3">
                <label class="form-label">Type</label>
                <input type="text" name="prod-type" class="form-control" required value="<?php echo $oldtype; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="prod-description" class="form-control" required value="<?php echo $olddescription; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="prod-price" class="form-control" required value="<?php echo $oldprice; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Restaurant ID</label>
                <input type="number" name="rest-id" class="form-control" required value="<?php echo $oldrestaurant_id; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Photo</label>
                <input type="file" class="form-control" name="prod-photo" required>
            </div>

            <div class="mb-3 d-flex justify-content-center">
                <button type="submit" name="update-product" class="btn btn-dark btn-lg">Update Product</button>
            </div>
        </form>
    </div>
    <div class="col-2"></div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
