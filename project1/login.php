
<?php
session_start();
include("connect.php");

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $sql = "SELECT user_id, username, password, role FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) >= 1) {
        $user_info = mysqli_fetch_assoc($result);
        if (password_verify($password, $user_info["password"])) {
            $_SESSION["user_id"] = $user_info["user_id"];
            $_SESSION["username"] = $user_info["username"];
            $_SESSION["role"] = $user_info["role"];
            $_SESSION["loggedIn"] = true;
            session_write_close();

            if ($user_info['role'] == "Customer") {
                header("Location: customer-panel.php");
                exit();
            } else if ($user_info['role'] == "Admin") {
                header("Location: admin-panel.php");
                exit();
            } else {
                header("Location: manager-panel.php");
                exit();
            }
        } else {
            header("Location: login.php?error=Incorrect Info");
        }
    } else {
        header("Location: login.php?error=Incorrect Info");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

        .login-box {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.5);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .logo {
            width: 80px;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }

        .btn-green {
            background-color: #28a745;
            color: white;
        }

        .btn-green:hover {
            background-color: #218838;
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
    </style>
</head>

<body>
    <div class="login-box">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn%3AANd9GcQ99hr7IWehZf8f0Vj5P1INWEuKP7cW0Vz6hQ&usqp=CAU" alt="GrabFood Logo" class="logo">
        <form action="login.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <p class="text-center">Don't have an account? <a href="sign-up.php" class="text-light">Sign up</a>.</p>
            <div class="d-grid mb-3">
                <button type="submit" name="login" class="btn btn-green">Login</button>
            </div>
            <div class="d-grid mb-3">
                <button type="button" onclick="window.location.href='sign-up.php';" class="btn btn-secondary">Sign Up</button>
            </div>
            <div class="d-grid">
                <button type="reset" class="btn btn-outline-light">Clear</button>
            </div>
        </form>
        <div class="social-auth text-center mt-4">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-google-plus-g"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
        <?php
        if (isset($_GET["error"])) {
            $error = $_GET['error'];
            echo "<div class='text-center mt-4'>$error</div>";
        }
        ?>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>