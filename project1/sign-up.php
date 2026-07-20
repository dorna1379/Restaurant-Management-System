<?php
include("connect.php");

    if(isset($_POST["signup"])){
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $conf = $_POST["confirm_password"];

        
            if($conf != $password){
                $error="Passwords don't match!";
                header("Location: sign-up.php?error=$error");
                exit();                    
            }

            $sql = "SELECT * from users where username = '$username';";
            $result = mysqli_query($conn,$sql);
            if(mysqli_num_rows($result)>=1){
                $error = "username already exist!";
                header("Location: sign-up.php?error=$error");
                exit();
                }

            $hashed_password = password_hash($password,PASSWORD_DEFAULT);
    
            $sql = "INSERT INTO users(username,email,password,role) VALUES('$username','$email','$hashed_password','customer')";
            if(mysqli_query($conn, $sql)){
                    header("Location:login.php");
                    exit();
                }
            else{
                echo"<script>alert('Error!')</script>";
                }    
     
             

        

    }
    ?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.css">
    <style>
    body {
        background: radial-gradient(circle, rgba(13, 66, 30, 0.9), rgba(0, 40, 15, 0.9));
        color: white;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-container {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
        max-width: 500px;
        width: 100%;
    }

    .btn-green {
        background-color: #0d421e;
        color: white;
    }

    .btn-green:hover {
        background-color: #092d14;
    }

    .social-auth a {
        color: white;
        font-size: 1.5rem;
        margin: 0 10px;
        text-decoration: none;
    }

    .social-auth a:hover {
        color: #cccccc;
    }
    .logo {
            width: 80px;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }

</style>

</head>
        
<body>
    <div class="form-container">
        
        <form action="sign-up.php" method="post">

        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn%3AANd9GcQ99hr7IWehZf8f0Vj5P1INWEuKP7cW0Vz6hQ&usqp=CAU" alt="GrabFood Logo" class="logo">
          
             
            <div class="mb-3">
            <input type="hidden"  name="id">
                <label for="username" class="form-label">Username:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">email:</label>
                <input type="text" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="confirm-password" class="form-label">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm_password" class="form-control" required>
            </div>
           
            <p class="text-center">Already have an account? <a href="login.php" class="text-light">Login</a>.</p>
            <div class="d-grid mb-3">
                <button type="submit" name="signup" class="btn btn-green">Sign Up</button>
            </div>
            <div class="d-grid mb-3">
            <button type="button" onclick="window.location.href='/project1/login.php';" class="btn btn-secondary">Login</button>

            </div>
            <div class="d-grid mb-3">
                <button type="reset" class="btn btn-outline-light">Clear</button>
            </div>
        </form>
        <div class="social-auth text-center mt-4">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-google-plus-g"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
