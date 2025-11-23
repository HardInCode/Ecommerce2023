<?php

if (isset($_GET['delete_pay_method'])) {
    $delete_id = $_GET['delete_pay_method'];

    // delete query
    $delete_mthod = "DELETE FROM `payment_method` WHERE method_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_mthod);
    if ($result_delete) {
        echo "<script>alert('Method Deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>