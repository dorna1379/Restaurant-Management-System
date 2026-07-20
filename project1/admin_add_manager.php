<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Add Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-vh-100">

<?php 
    include("admin-nav.php");
    include 'session-admin.php';
    include("connect.php");

    if(isset($_POST["add-new-manager-submit"])){
        $username = $_POST["user-name"];
        $address = $_POST["manager-address"];
        $password = $_POST["manager-password"];

        $restaurant = $_POST["assign-rest"];

        $hash_password = password_hash($password,PASSWORD_DEFAULT); 
        if($restaurant != "none"){
            $sql = "SELECT rest_id from restaurants where name = '$restaurant'";
            $result = mysqli_query($conn,$sql);
            
            if (mysqli_num_rows($result)==1){
                $row = mysqli_fetch_assoc($result);
                $rest_id = $row["rest_id"];
            }
    

            $sql = "INSERT INTO users(username,password,role,address,rest_id,restaurant_name) VALUES('$username','$hash_password','manager','$address','$rest_id','$restaurant')";
            if(mysqli_query($conn, $sql)){
                echo "<script>alert('added manager!!');</script>";
                $sql = "UPDATE restaurants SET has_manager = 'yes' WHERE rest_id = '$rest_id'";
                if (mysqli_query($conn, $sql)) {
                    echo "restaurant is taken.";
                } else {
                    echo "<script>alert('Error updating restaurant table!');</script>";
                }            
            }
            else{
                echo "<script>alert('error with adding manager!!');</script>";
            }
            
        }
        else{
            echo "<script>alert('You should select a restaurant!!');</script>";
        }
    }
    ?>
<form action="admin_add_manager.php" method="POST"></form>
<main class="pt-5 mt-5">
    <div class="row">
        <div class="col-2"></div>
        <div class="col-8">
            <div class="title mb-3 d-flex justify-content-center">
            <h1>Add New Manager</h1>
            </div>
           
              
                <div class="mb-3">
                    <label for="" class="form-label"> Username</label>
                    <input type="text" name="user-name" class="form-control" required minlength="3"><br>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label"> Password</label>
                    <input type="password" name="manager-password" class="form-control" required minlength="5"><br>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">address</label>
                    <input type="text" name="manager-address" class="form-control" required minlength="5"><br>
                </div>
                <div class="mb-3">
                    <label for="assign-rest" class="form-label"> Assign restaurant</label>
                    <select name="assign-rest" class="form-select" aria-label="Default select example" required>
                    <option value="none" selected>Choose a restaurant</option>
                        <?php
                        $sql = "SELECT * from restaurants where has_manager != 'yes';";
                        $result = mysqli_query($conn,$sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';                        }
                        ?>
                    </select><br>                
                </div>
                <div class="mb-3 d-flex justify-content-center">
                    <button type="submit" name="add-new-manager-submit" class="btn btn-dark btn-lg">Add Manager</button><br>
                </div>
            </form>
        </div>
        <div class="col-2"></div>
    </div>
</main>
                        </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>