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
    <title>User Registration</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="Css/Stylee.css">
</head>
<body>
<div class="container-fluid my-3">
    <h2 class="text-center">User Registration</h2>
    <div class="row d-flex align-items-center justify-content-center">
        <div class="col-lg-12 col-xl-6">
            <form action="" method="post" enctype="multipart/form-data">
                <!-- username field -->
                <div class="form-outline mb-4">
                    <label for="user_username" class="form-label">Username</label>
                    <input type="text" id="user_username" class="form-control" placeholder="Enter your username" autocomplete="off" required="required" name="user_username">
                </div>
                <!-- email field -->
                <div class="form-outline mb-4">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="text" id="user_email" class="form-control" placeholder="Enter your email" autocomplete="off" required="required" name="user_email">
                </div>
                <!-- image field -->
                <div class="form-outline mb-4">
                    <label for="user_image" class="form-label">User Image</label>
                    <input type="file" id="user_image" class="form-control" autocomplete="off" required="required" name="user_image">
                </div>
                <!-- password field -->
                <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" class="form-control" placeholder="Enter your password" autocomplete="off" required="required" name="user_password">
                </div>
                <!-- repeat password field -->
                <div class="form-outline mb-4">
                    <label for="confirm_user_password" class="form-label">Confirm password</label>
                    <input type="password" id="confirm_user_password" class="form-control" placeholder="Confirm password" autocomplete="off" required="required" name="confirm_user_password">
                </div>
                <!-- address field -->
                <div class="form-outline mb-4">
                    <label for="user_address" class="form-label">Address</label>
                    <input type="text" id="user_address" class="form-control" placeholder="Enter your address" autocomplete="off" required="required" name="user_address">
                </div>
                <!-- contact field -->
                <div class="form-outline mb-4">
                    <label for="user_contact" class="form-label">Mobile number</label>
                    <input type="text" id="user_contact" class="form-control" placeholder="Enter your mobile number" autocomplete="off" required="required" name="user_contact">
                </div>
                <!-- button -->
                <div class="mt-4 pt-2">
                    <input type="submit" value="Register" class="bg-dark text-light  py-2 px-3 border-0" name="user_register">
                    <p class="small fw-bold mt-2 pt-1 mb-0">have an account? <a href="users_login.php"> Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['user_register'])) {
    $user_username = $_POST['user_username'];
    $user_email = $_POST['user_email'];
    $user_password = $_POST['user_password'];
    $hash_password = password_hash($user_password, PASSWORD_DEFAULT); //encrypt password
    $confirm_user_password = $_POST['confirm_user_password'];
    $user_address = $_POST['user_address'];
    $user_contact = $_POST['user_contact'];

    $user_image = $_FILES['user_image']['name'];
    $user_image_temp = $_FILES['user_image']['tmp_name'];
    $user_ip = getIPAddress();

    // Select query to check if username already exists
    $select_username_query = "SELECT * FROM `users` WHERE username = '$user_username'";
    $result_username = mysqli_query($conn, $select_username_query);
    $rows_username = mysqli_num_rows($result_username);

    // Select query to check if email already exists
    $select_email_query = "SELECT * FROM `users` WHERE user_email = '$user_email'";
    $result_email = mysqli_query($conn, $select_email_query);
    $rows_email = mysqli_num_rows($result_email);
    
    if ($rows_username > 0 && $rows_email > 0) {
        echo "<script>alert('Username & Email already exists')</script>";
    } elseif ($rows_username > 0) {
        echo "<script>alert('Username already exists')</script>";
    } else if ($rows_email > 0) {
        echo "<script>alert('Email already exists')</script>";
    } else if ($user_password != $confirm_user_password) {
        echo "<script>alert('Password doesnt match')</script>";
    } else {
        // Move uploaded image to directory
        move_uploaded_file($user_image_temp, "users_image/$user_image");
        
        // Insert query to add new user
        $insert_query = "INSERT INTO `users` (username, user_email, user_password, user_image, user_ip, user_address, user_mobile) VALUES ('$user_username', '$user_email', '$hash_password', '$user_image', '$user_ip', '$user_address', '$user_contact')";
    
        // Execute insert query
        $sql_execute = mysqli_query($conn, $insert_query);
        
        if ($sql_execute) {
            echo "<script>alert('Data inserted successfully')</script>";
        } else {
            die(mysqli_error($conn));
        }
    }

    // selecting cart items
    $select_cart_items = "SELECT * FROM `cart_details` WHERE ip_address = '$user_ip'";
    $result_cart = mysqli_query($conn, $select_cart_items);
    $rows_count = mysqli_num_rows($result_cart);
    if ($rows_count > 0) {
        $_SESSION['username'] = $user_username;
        echo "<script>alert('you have items in your cart')</script>";
        echo "<script>window.open('checkout.php','_self')</script>";
    } else {
        echo "<script>window.open('../index.php','_self')</script>";
        
    }
}
?>

</body>
</html>
