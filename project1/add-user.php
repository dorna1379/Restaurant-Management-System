<?php
include 'session-admin.php'; // First to prevent unauthorized access
include 'admin-nav.php';     // Then load UI
include("connect.php");

if (isset($_POST["submit_but"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $role = $_POST["role"];

    // Check if username exists
    $sql = "SELECT * FROM users WHERE username = '$username';";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) >= 1) {
        $error = "username already exists!";
        header("Location: add-user.php?error=$error");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    if ($role == "Manager" && isset($_POST["restaurant"])) {
        $restaurant_id = $_POST["restaurant"];
    
        // // Check if this user is already assigned to a restaurant
        // $check_user_sql = "SELECT rest_id FROM users WHERE user_id = '$user_id' AND rest_id IS NOT NULL";
        // $check_user_result = mysqli_query($conn, $check_user_sql);
    
        // if (mysqli_num_rows($check_user_result) > 0) {
        //     // Already assigned - delete this new user to prevent inconsistency
        //     mysqli_query($conn, "DELETE FROM users WHERE user_id = $user_id");
        //     $error = "This manager is already assigned to a restaurant.";
        //     header("Location: add-user.php?error=" . urlencode($error));
        //     exit();
        // }
    
        // Check if the restaurant already has a manager
        $check_rest_sql = "SELECT has_manager FROM restaurants WHERE rest_id = $restaurant_id";
        $rest_result = mysqli_query($conn, $check_rest_sql);
        $rest_data = mysqli_fetch_assoc($rest_result);
    
        if ($rest_data['has_manager'] == 'no') {
            // Create user
            $create_user_sql = "INSERT INTO users(username, password, email, role) VALUES('$username', '$hashed_password', '$email', '$role')";
            mysqli_query($conn, $create_user_sql);
            
            // Get new user id
            $get_id_query = "SELECT user_id from users where username='$username'";
            $get_user_id_result = mysqli_query($conn, $get_id_query);
            $user_id = mysqli_fetch_assoc($get_user_id_result)["user_id"];

            $update_rest_sql = "UPDATE restaurants SET user_id = '$user_id', has_manager = 'Yes' WHERE rest_id = $restaurant_id";
            $update_user_sql = "UPDATE users SET rest_id = $restaurant_id WHERE user_id = '$user_id'";
            mysqli_query($conn, $update_rest_sql);
            mysqli_query($conn, $update_user_sql);

        } else {
            // Restaurant already has a manager – delete user and show error
            mysqli_query($conn, "DELETE FROM users WHERE user_id = '$user_id'");
            $error = "This restaurant already has a manager assigned.";
            header("Location: add-user.php?error=" . urlencode($error));
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script type="text/javascript">
        function toggleRestaurantDropdown() {
            var role = document.getElementById("role").value;
            var restaurantDropdown = document.getElementById("restaurantDropdown");
            if (role === "Manager") {
                restaurantDropdown.classList.remove("hidden");
            } else {
                restaurantDropdown.classList.add("hidden");
            }
        }
    </script>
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
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .btn-green {
            background-color: #28a745;
            color: white;
        }

        .btn-green:hover {
            background-color: #218838;
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Add User</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">User added successfully!</div>
        <?php endif; ?>
        <form action="add-user.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role:</label>
                <select id="role" name="role" class="form-control" required onchange="toggleRestaurantDropdown()">
                    <option value="">Select Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Manager">Manager</option>
                    <option value="Customer">Customer</option>
                </select>
            </div>
            <div class="mb-3 d-flex justify-content-between">
                <button type="submit" name="submit_but" class="btn btn-green">Submit</button>
                <button type="reset" class="btn btn-outline-light">Clear</button>
            </div>
            <div class="mb-3 hidden" id="restaurantDropdown">
                <label for="restaurant" class="form-label">List of Restaurants:</label>
                <select id="restaurant" name="restaurant" class="form-control">
                    <option value="">Select Restaurant</option>
                    <?php
                    // Fetch restaurant list from database
                    $sql = "SELECT rest_id, name FROM restaurants WHERE has_manager = 'No'";

                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row["rest_id"]}'>{$row["name"]}</option>";
                    }
                    ?>
                </select>
            </div>
        </form>
    </div>
</body>

</html>