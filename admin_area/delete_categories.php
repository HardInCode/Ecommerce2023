<?php

if (isset($_GET['delete_category'])) {
    $delete_id = $_GET['delete_category'];

    // delete query
    $delete_cat = "DELETE FROM `categories` WHERE category_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_cat);
    if ($result_delete) {
        echo "<script>alert('Category Deleted successfully')</script>";
        echo "<script>window.open('index.php', '_self')</script>";
    }
}

?>