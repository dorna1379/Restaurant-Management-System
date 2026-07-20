<?php 
include 'connect.php';

if (!isset($_GET["id"])) {
    die('Manager ID not provided.');
}
$id = $_GET["id"];

$sql = "SELECT * FROM users WHERE user_id = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $oldusername = $row['username'];
    $oldemail = $row['email'];
} else {
    die('Manager not found.');
}

if (isset($_POST["update-manager"])) {
    $username = $_POST["username"];
    $email = $_POST["manager-email"];
    $password = $_POST["manager-password"];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $restaurant = $_POST["assign-rest"];
    $id = $_POST["id"];

    // Get current rest_id assigned to this user
    $sql = "SELECT rest_id FROM users WHERE user_id = '$id'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $rest_id = $row["rest_id"];
        
        // Set the previous restaurant's manager status to 'no' and user id to null
        $sql = "UPDATE restaurants SET has_manager = 'no', user_id = NULL WHERE rest_id = '$rest_id'";
        mysqli_query($conn, $sql);
    }

    // Get new restaurant rest_id
    $sql = "SELECT rest_id FROM restaurants WHERE name = '$restaurant'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $new_rest_id = $row["rest_id"];
    } else {
        die("Invalid restaurant selected.");
    }

    // Update user info
    $sql = "UPDATE users 
            SET username = '$username',
                password = '$hashed_password',
                email = '$email',
                restaurant_name = '$restaurant',
                rest_id = '$new_rest_id' 
            WHERE user_id = '$id'";
            
    if (mysqli_query($conn, $sql)) {
        // Set new restaurant as taken
        $sql = "UPDATE restaurants SET has_manager = 'yes', user_id = $id WHERE rest_id = '$new_rest_id'";
        mysqli_query($conn, $sql);

        echo "<script>alert('Manager updated successfully!');</script>";
        header('Location: manage-users.php');
        exit();
    } else {
        echo "<script>alert('Error updating manager.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Update Manager</title>
    <link rel="stylesheet" href="./CSS/home-page.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">
<?php include 'admin-nav.php'; include 'session-admin.php'; ?>

<main class="pt-5 mt-5">
    <div class="row">
        <div class="col-2"></div>
        <div class="col-8">
            <div class="title mb-3 d-flex justify-content-center">
                <h1>Update Manager</h1>
            </div>
            <form action="update-manager.php?id=<?php echo $id; ?>" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $oldusername; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="manager-password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="manager-email" class="form-control" value="<?php echo $oldemail; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Assign Restaurant</label>
                    <select name="assign-rest" class="form-select" required>
                        <option value="none">Choose a restaurant</option>
                        <?php
                        $sql = "SELECT * FROM restaurants 
                                WHERE has_manager != 'yes' 
                                OR rest_id = (SELECT rest_id FROM users WHERE user_id = '$id')";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3 d-flex justify-content-center">
                    <button type="submit" name="update-manager" class="btn btn-dark btn-lg">Update Manager</button>
                </div>
            </form>
        </div>
        <div class="col-2"></div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
