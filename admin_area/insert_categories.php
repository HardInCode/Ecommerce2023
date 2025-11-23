<?php
include('../includes/connect.php');

if (isset($_POST['insert_cat'])) {
  $category_title = $_POST['cat_title'];
  
  // Check if the admin_id session variable is set
  if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Admin session not set')</script>";
    exit; // Exit the script if admin session is not set
  }

  $admin_id = $_SESSION['admin_id']; 

  // Check if the category_title already exists
  $select_query = "SELECT * FROM categories WHERE category_title = '$category_title'";
  $result_select = mysqli_query($conn, $select_query);
  $number = mysqli_num_rows($result_select);

  if ($number > 0) {
    echo "<script>alert('This category is already present in the database')</script>";
  } else {
    $insert_query = "INSERT INTO categories (category_title, admin_id) VALUES ('$category_title', $admin_id)";
    $result = mysqli_query($conn, $insert_query);

    if ($result) {
      echo "<script>alert('Category has been inserted successfully')</script>";
    }
  }
}
?>
<h2 class="text-center">Insert Categories</h2>
<form action="" method="post" class="mb-2">
<div class="input-group mb-3">
  <span class="input-group-text bg-dark text-light" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" name="cat_title" placeholder="Insert Categories" aria-label="categories" aria-describedby="basic-addon1">
</div>
<div class="input-group w-10 mb-2 m-auto">
  <input type="submit" class="bg-dark text-light border-0 p-2 my-2" name="insert_cat" value="Insert Categories">
</div>
</form>
