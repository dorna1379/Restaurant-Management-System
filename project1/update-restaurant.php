<?php 
include 'connect.php';
$id = $_GET["id"];
$sql = "SELECT * FROM restaurants where rest_id = '$id'";

$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $oldname = $row['name'];
    $oldphone = $row['phone'];
    $oldaddress = $row['location'];

}

if(isset($_POST["update-rest"])){
    $name = $_POST["rest-name"] ;
    $phone = $_POST["rest-phone"];
    $location = $_POST["rest-location"];
    $upid = $_POST["id"];
    if ($_FILES["rest-photo"]["error"] == 0){
        $photo = "rests/". basename($_FILES["rest-photo"]["name"]);
        move_uploaded_file($_FILES["rest-photo"]["tmp_name"], $photo);
    }

    $sql = "UPDATE restaurants SET name = '$name', location = '$location',logo = '$photo',phone ='$phone' WHERE rest_id = $upid";
    if(mysqli_query($conn, $sql)){
        header("Location:manage-restaurants.php");
exit();

        

    }
    else{
        echo "<script>alert('error with updating !!');</script>";
    }


}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Update restaurants</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-vh-100">

<?php 
    include("admin-nav.php");
    include 'session-admin.php';

    ?>
    <main class="pt-5 mt-5">
    <div class="row">
        <div class="col-2"></div>
        <div class="col-8">
            <div class="title mb-3 d-flex justify-content-center">
            <h1>Update restaurant</h1>
            </div>
            <form action="update-restaurant.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                <input type="hidden" value="<?php echo $id; ?>" name="id">
                    <label for="" class="form-label">restaurant Name</label>
                    <input type="text" name="rest-name" class="form-control" required value="<?php echo $oldname ?>"><br>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Phone Number</label>
                    <input type="text" name="rest-phone" class="form-control" required value="<?php echo $oldphone ?>"><br>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                    <input type="text" name="rest-location" class="form-control" required value="<?php echo $oldaddress ?>"><br> 
                </div>
               
                <div class="mb-3">
                    <label for="" class="form-label">photo</label>
                    <input type="file" class="custom-file-input form-control" accept="jpg, jpeg, png" id="customFile" name="rest-photo" required>   
                </div><br><br>
                <div class="mb-3 d-flex justify-content-center">
                    <button type="submit" name="update-rest" class="btn btn-dark btn-lg">Update rest</button>
                </div>
            </form>
        </div>
        <div class="col-2"></div>
    </div>
</main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>