<?php

if (isset($_GET['edit_brand'])) {
  $edit_brand_id = $_GET['edit_brand'];
  $get_brands = "SELECT * FROM `brands` WHERE brand_id = $edit_brand_id ";
  $result = mysqli_query($conn, $get_brands);
  $row = mysqli_fetch_assoc($result); 
  $brand_title= $row['brand_title'];
}

?>


<div class="container mt-5">
    <h1 class="text-center">Edit Brand</h1>
    <form action="" method="post">
        <div class="form-outline w-50 m-auto mb-4">
            <label for="brand_title" class="form-label">Brand Title</label>
            <input type="text" name="brand_title" id="brand_title" class="form-control" required = "required" value="<?php echo $brand_title ?>">
        </div>
        <div class="text-center">
          <input type="submit" value="Update Brand" name="edit_brnd" class="btn btn-dark text-light px-3 mb-3">
        </div>
    </form>
</div>


<!-- editing brand -->

<?php

if (isset($_POST['edit_brnd'])) {
    $brnd_title = $_POST['brand_title'];
               
      
    // checking for fields empty or not
    if ($brnd_title == '') {
        echo "<script>alert('Please fill the fields')</script>";
        
    }  else {

        // update query
        $update_brand = "UPDATE `brands` SET brand_title = '$brnd_title' WHERE brand_id = $edit_brand_id";
        $result_update = mysqli_query($conn, $update_brand);
        if ($result_update) {
            echo "<script>alert('Brand updated successfully')</script>";
            echo "<script>window.open('index.php', '_self')</script>";
        }
    }
}

?>