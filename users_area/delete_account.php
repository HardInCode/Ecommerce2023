<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
</head>
<body>
    <h3 class="text-danger mb-4">Delete Account?</h3>
    <form action="" method="post">
        <div class="form-outline w-50 m-auto mb-4">
            <input type="submit" value="Delete Account" class="form-control text-danger" name="delete">
        </div>
        <div class="form-outline w-50 m-auto">
            <input type="submit" value="Don't delete account" class="form-control text-success" name="dont_delete">
        </div>
    </form>
</body>
</html>

<?php

if (isset($_SESSION['username'])) {
    $username_session = $_SESSION['username'];
    
    if (isset($_POST['delete'])) {
        $delete_query = "DELETE FROM `users` WHERE username = '$username_session'";
        $result = mysqli_query($conn, $delete_query);
        if ($result) {
            session_destroy();
            echo "<script>alert('Account deleted successfully')</script>";
            echo "<script>window.open('../index.php', '_self')</script>";
        } else {
            echo "<script>alert('Error deleting account')</script>";
        }
    }

    if (isset($_POST['dont_delete'])) {
        echo "<script>window.open('profile.php', '_self')</script>";
    }
} else {
    // Redirect to login page or handle session expiration
    echo "<script>window.open('../login.php', '_self')</script>";
}
?>
