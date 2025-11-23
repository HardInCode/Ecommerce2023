<!-- connect file -->
<?php
include('../includes/connect.php');
include('../function/common_function.php');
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
    <h2 class="text-center">Admin Registration</h2>
    <div class="row justify-content-center"> <!-- Changed to justify-content-center -->
        <div class="col-lg-6 col-xl-5">
            <div class="card">
                <img src="product_images/Atmin.jpg" alt="admin register" class="card-img-top"> <!-- Changed to card-img-top -->
                <div class="card-body">
                    <form action="" method="post">
                        <!-- adminname field -->
                        <div class="form-group">
                            <label for="admin_name">Admin name</label>
                            <input type="text" id="admin_name" class="form-control" placeholder="enter admin name" autocomplete="off" required="required" name="admin_name">
                        </div>
                        <!-- email field -->
                        <div class="form-group">
                            <label for="admin_email">Email</label> <!-- Changed to Email -->
                            <input type="email" id="admin_email" class="form-control" placeholder="email" autocomplete="off" required="required" name="admin_email"> <!-- Changed type to email -->
                        </div>
                        <!-- password field -->
                        <div class="form-group">
                            <label for="admin_password">Password</label>
                            <input type="password" id="admin_password" class="form-control" placeholder="password" autocomplete="off" required="required" name="admin_password"> <!-- Changed type to password -->
                        </div>
                        <!-- confirm password field -->
                        <div class="form-group">
                            <label for="confirm_password">Confirm password</label> <!-- Changed to confirm_password -->
                            <input type="password" id="confirm_password" class="form-control" placeholder="confirm password" autocomplete="off" required="required" name="confirm_password"> <!-- Changed id and name to confirm_password -->
                        </div>
                        <!-- button -->
                        <div class="mt-4 pt-2">
                            <input type="submit" value="Register" class="btn btn-dark py-2 px-3 border-0" name="admin_register"> <!-- Changed class to btn btn-dark -->
                            <p class="small fw-bold mt-2 pt-1 mb-0">have an account? <a href="admin_login.php">Login</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php

if (isset($_POST['admin_register'])) {
    $admin_name = $_POST['admin_name'];
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];
    $hash_password = password_hash($admin_password, PASSWORD_DEFAULT); //encrypt password
    $confirm_password = $_POST['confirm_password'];
    

    // select query 
    // Select query to check if username already exists
    $select_admin_name_query = "SELECT * FROM `admin_table` WHERE admin_name = '$admin_name'";
    $result_admin_name = mysqli_query($conn, $select_admin_name_query);
    $rows_adminname = mysqli_num_rows($result_admin_name);

    // Select query to check if email already exists
    $select_email_query = "SELECT * FROM `admin_table` WHERE admin_email = '$admin_email'";
    $result_email = mysqli_query($conn, $select_email_query);
    $rows_email = mysqli_num_rows($result_email);

    if ($rows_adminname > 0 && $rows_email > 0) {
        echo "<script>alert('Admin name & Email already exists')</script>";
    } elseif ($rows_adminname > 0) {
        echo "<script>alert('Admin name already exists')</script>";
    } else if ($rows_email > 0) {
        echo "<script>alert('Email already exists')</script>";
    } else if ($admin_password != $confirm_password) {
        echo "<script>alert('Password doesnt match')</script>";
    } else {

        // insert query
        $admin_data = "INSERT INTO `admin_table` (admin_name, admin_email, admin_password) VALUES ('$admin_name', '$admin_email', '$hash_password')";
        $result_insert = mysqli_query($conn, $admin_data);

        if ($result_insert) {
            echo "<script>alert('Data inserted successfully')</script>";
        } else {
            die(mysqli_error($conn));
        }

    }



    
}
?>

</body>
</html>
