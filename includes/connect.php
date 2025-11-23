<?php
$conn = mysqli_connect('localhost', 'root','', 'ecommerce' );

if (!$conn) {
    die(mysqli_error($conn));
}
?>