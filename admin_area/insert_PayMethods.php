<?php
include('../includes/connect.php');

if (isset($_POST['insert_payMethod'])) {
  // Get the method_title from the form
  $method_title = mysqli_real_escape_string($conn, $_POST['method_title']);

  // Check if the admin_id is set in the session
  if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Admin session not set')</script>";
    exit; // Exit the script if admin session is not set
  }
  
  // Get the admin_id from the session
  $admin_id = $_SESSION['admin_id']; 

  // Check if the method_title already exists
  $select_query = "SELECT * FROM payment_method WHERE method_title = '$method_title'";
  $result_select = mysqli_query($conn, $select_query);
  $number = mysqli_num_rows($result_select);

  if ($number > 0) {
    echo "<script>alert('This Method is already present in the database')</script>";
  } else {
    // Insert the new payment method
    $insert_query = "INSERT INTO payment_method (method_title, admin_id) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, 'si', $method_title, $admin_id);
    
    if (mysqli_stmt_execute($stmt)) {
      echo "<script>alert('Method has been inserted successfully')</script>";
    } else {
      echo "<script>alert('Failed to insert method')</script>";
    }

    mysqli_stmt_close($stmt);
  }
}
?>
<h2 class="text-center">Insert Method</h2>
<form action="" method="post" class="mb-2">
<div class="input-group mb-3">
  <span class="input-group-text bg-dark text-light" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" name="method_title" placeholder="Insert Method" aria-label="methods" aria-describedby="basic-addon1">
</div>
<div class="input-group w-10 mb-2 m-auto">
  <input type="submit" class="bg-dark border-0 p-2 my-3 text-light" name="insert_payMethod" value="Insert Method">
</div>
</form>
