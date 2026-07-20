<?php 
include 'session-admin.php'; // First to prevent unauthorized access
include 'admin-nav.php';     // Then load UI
include("connect.php");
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
        <h2>Add Restaurant</h2>
        <form action="add-restaurant.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Restaurant Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location:</label>
                <input type="text" id="location" name="location" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="text" id="phone" name="phone" class="form-control" required>
            </div>
            <div class="mb-3"><br/>
                    <label for="" class="form-label">photo</label>
                    <input type="file" class="custom-file-input form-control" accept="jpg, jpeg, png" id="customFile" name="rest-photo" required>   
                </div>
                <div class="mb-3 d-flex justify-content-center">
                    <button type="submit" name="add-new-rest-submit" class="btn btn-dark btn-lg">Add restaurant</button>
                    <button type="reset" class="btn btn-outline-light">Clear</button>
                </div>
            </form>
        </div>
        <div class="col-2"></div>
    </div>
</main>
    <?php 
include 'connect.php';
if (isset($_POST["add-new-rest-submit"])) 
    {
    $name = $_POST["name"] ;
    $location = $_POST["location"];
    $phone = $_POST["phone"];
    if ($_FILES["rest-photo"]["error"] == 0){
        $logo = "rests/". basename($_FILES["rest-photo"]["name"]);
        move_uploaded_file($_FILES["rest-photo"]["tmp_name"], $logo);
    } else {
        $logo = "";
    }

    $sql = "INSERT INTO restaurants(name,location,phone,logo) VALUES ('$name','$location','$phone','$logo')";
    if(mysqli_query($conn, $sql)){
        $msg = $name." Added..";
        

    }
    else{
        $msg = "Adding a restaurant failed .. ".mysqli_error($conn);
    }


}

?>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
