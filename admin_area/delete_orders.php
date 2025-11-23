<?php

if (isset($_GET['delete_orders'])) {
    $delete_id = $_GET['delete_orders'];

    // delete query
    $delete_order = "DELETE FROM `user_orders` WHERE order_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_order);
    if ($result_delete) {
        echo "<script>alert('Order Deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>