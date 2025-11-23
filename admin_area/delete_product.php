<?php

if (isset($_GET['delete_products'])) {
    $delete_id = $_GET['delete_products'];

    // delete query
    $delete_product = "DELETE FROM `products` WHERE product_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_product);
    if ($result_delete) {
        echo "<script>alert('Product Deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>