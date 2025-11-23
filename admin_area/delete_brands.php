<?php

if (isset($_GET['delete_brand'])) {
    $delete_id = $_GET['delete_brand'];

    // delete query
    $delete_brnd = "DELETE FROM `brands` WHERE brand_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_brnd);
    if ($result_delete) {
        echo "<script>alert('Brand Deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>