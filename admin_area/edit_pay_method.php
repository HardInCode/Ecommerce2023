<?php

if (isset($_GET['edit_pay_method'])) {
  $edit_method = $_GET['edit_pay_method'];
  $get_methods = "SELECT * FROM `payment_method` WHERE method_id = $edit_method ";
  $result = mysqli_query($conn, $get_methods);
  $row = mysqli_fetch_assoc($result); 
  $method_title = $row['method_title'];
}

?>


<div class="container mt-5">
    <h1 class="text-center">Edit Method</h1>
    <form action="" method="post">
        <div class="form-outline w-50 m-auto mb-4">
            <label for="method_title" class="form-label">method Title</label>
            <input type="text" name="method_title" id="method_title" class="form-control" required = "required" value="<?php echo $method_title ?>">
        </div>
        <div class="text-center">
          <input type="submit" value="Update method" name="edit_met" class="btn btn-dark text-light px-3 mb-3">
        </div>
    </form>
</div>


<!-- editing method -->

<?php

if (isset($_POST['edit_met'])) {
    $mthod_title = $_POST['method_title'];
               
      
    // checking for fields empty or not
    if ($method_title == '') {
        echo "<script>alert('Please fill the fields')</script>";
        
    }  else {

        // update query
        $update_method = "UPDATE `payment_method` SET method_title = '$mthod_title' WHERE method_id = $edit_method";
        $result_update = mysqli_query($conn, $update_method);
        if ($result_update) {
            echo "<script>alert('method updated successfully')</script>";
            echo "<script>window.open('index.php', '_self')</script>";
        }
    }
}

?>