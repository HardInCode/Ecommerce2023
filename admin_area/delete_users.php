<?php

if (isset($_GET['delete_users'])) {
    $delete_id = $_GET['delete_users'];

    // delete query
    $delete_user = "DELETE FROM `users` WHERE user_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_user);
    if ($result_delete) {
        echo "<script>alert('User deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>