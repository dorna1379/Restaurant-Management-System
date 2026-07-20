<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Managers</title>
    <link rel="stylesheet" href="./CSS/home-page.css">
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
   
    </div>
    <div class="row">
        <div class="col-sm-12 pt-5 d-flex justify-content-center">
        <div class="table-responsive">
        <table class="table table-hover table-bordered">
        <tr>
        <thead class="table-dark">
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>restaurant ID</th>
            <th>Asigned restaurant</th>
            <th colspan="2" style="text-align: center;">Action</th>
        </thead>
        </tr>
        <tbody>
        <?php 
        include 'connect.php';
        $sql = "SELECT u.user_id, u.username, u.email, u.rest_id, r.name
                FROM users u NATURAL JOIN restaurants r where u.role ='manager';";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>". $row["user_id"] ."</td>";
            echo "<td>". $row["username"] ."</td>";
            echo "<td>". $row["email"] ."</td>";
            echo "<td>". $row["rest_id"] ."</td>";
            echo "<td>". $row["name"] ."</td>";

            echo "<td> <button class='btn btn-outline-dark' onclick='window.location.href=\"update-manager.php?id=".$row['user_id']."\"'>Update</button></td>";
            echo "<td> <button class='btn btn-dark' onclick='window.location.href=\"delete-manager.php?id=".$row['user_id']."\"'>Delete</button></td>";
            echo "</tr>";
        }

        ?>
        </tbody>
        </table>
        </div>
        </div>
    </div>
    </div>
</main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>