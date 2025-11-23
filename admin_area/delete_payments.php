<?php

if (isset($_GET['delete_payments'])) {
    $delete_id = $_GET['delete_payments'];

    // delete query
    $delete_payment = "DELETE FROM `user_payments` WHERE payment_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_payment);
    if ($result_delete) {
        echo "<script>alert('Payment Deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>