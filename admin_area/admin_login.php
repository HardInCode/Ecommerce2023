<!-- connect file -->
<?php
include('../includes/connect.php');
include('../function/common_function.php');
@session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="Css/Stylee.css">
</head>
<body>
<div class="container-fluid">
    <h2 class="text-center">Admin Login</h2>
    <div class="row justify-content-center"> <!-- Changed to justify-content-center -->
        <div class="col-lg-6 col-xl-5">
            <div class="card">
                <img src="product_images/Atmin.jpg" alt="admin register" class="card-img-top"> <!-- Changed to card-img-top -->
                <div class="card-body">
                    <form action="" method="post">
                        <!-- adminname field -->
                        <div class="form-group">
                            <label for="admin_name">Admin name</label>
                            <input type="text" id="admin_name" class="form-control" placeholder="name" autocomplete="off" required="required" name="admin_name">
                        </div>
                        <!-- password field -->
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" class="form-control" placeholder="password" autocomplete="off" required="required" name="admin_password"> 
                        </div>
                        <!-- button -->
                        <div class="mt-4 pt-2">
                            <input type="submit" value="Login" class="btn btn-dark py-2 px-3 border-0" name="admin_login"> <!-- Changed class to btn btn-dark -->
                            <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? <a href="admin_registration.php">Register</a></p>
                            <p class="small fw-bold mt-2 pt-1 mb-0"><a href="../users_area/users_login.php">Login as user</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php

include('../includes/connect.php');

if (isset($_POST['admin_login'])) {
    $admin_name = $_POST['admin_name'];
    $admin_password = $_POST['admin_password'];

    $select_query = "SELECT * FROM admin_table WHERE admin_name = '$admin_name'";
    $result = mysqli_query($conn, $select_query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row_data = mysqli_fetch_assoc($result);
        if (password_verify($admin_password, $row_data['admin_password'])) {
            $_SESSION['admin_id'] = $row_data['admin_id'];
            $_SESSION['admin_name'] = $row_data['admin_name'];
            echo "<script>alert('Login Successful')</script>";
            echo "<script>window.open('index.php', '_self')</script>";
        } else {
            echo "<script>alert('Invalid password')</script>";
        }
    } else {
        echo "<script>alert('Invalid username')</script>";
    }
}

?>



?>

</body>
</html>
