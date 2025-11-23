<?php
include('../includes/connect.php');

if (isset($_POST['insert_brand'])) {
  $brand_title = $_POST['brand_title'];
  
  // Check if the admin_id session variable is set
  if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Admin session not set')</script>";
    exit; // Exit the script if admin session is not set
  }

  $admin_id = $_SESSION['admin_id']; 

  // Check if the brand_title already exists
  $select_query = "SELECT * FROM brands WHERE brand_title = '$brand_title'";
  $result_select = mysqli_query($conn, $select_query);
  $number = mysqli_num_rows($result_select);

  if ($number > 0) {
    echo "<script>alert('This Brand is already present in the database')</script>";
  } else {
    $insert_query = "INSERT INTO brands (brand_title, admin_id) VALUES ('$brand_title', $admin_id)";
    $result = mysqli_query($conn, $insert_query);

    if ($result) {
      echo "<script>alert('Brand has been inserted successfully')</script>";
    }
  }
}
?>
<h2 class="text-center">Insert Brands</h2>
<form action="" method="post" class="mb-2">
<div class="input-group mb-3">
  <span class="input-group-text bg-dark text-light" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" name="brand_title" placeholder="Insert Brands" aria-label="brands" aria-describedby="basic-addon1">
</div>
<div class="input-group w-10 mb-2 m-auto">
  <input type="submit" class="bg-dark border-0 p-2 my-3 text-light" name="insert_brand" value="Insert Brands">
</div>
</form>
