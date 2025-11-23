<?php

if (isset($_GET['edit_category'])) {
  $edit_category = $_GET['edit_category'];
  $get_categories = "SELECT * FROM `categories` WHERE category_id = $edit_category ";
  $result = mysqli_query($conn, $get_categories);
  $row = mysqli_fetch_assoc($result); 
  $category_title = $row['category_title'];
}

?>


<div class="container mt-5">
    <h1 class="text-center">Edit Category</h1>
    <form action="" method="post">
        <div class="form-outline w-50 m-auto mb-4">
            <label for="category_title" class="form-label">Category Title</label>
            <input type="text" name="category_title" id="category_title" class="form-control" required = "required" value="<?php echo $category_title ?>">
        </div>
        <div class="text-center">
          <input type="submit" value="Update Category" name="edit_cat" class="btn btn-dark text-light px-3 mb-3">
        </div>
    </form>
</div>


<!-- editing category -->

<?php

if (isset($_POST['edit_cat'])) {
    $cat_title = $_POST['category_title'];
               
      
    // checking for fields empty or not
    if ($category_title == '') {
        echo "<script>alert('Please fill the fields')</script>";
        
    }  else {

        // update query
        $update_category = "UPDATE `categories` SET category_title = '$cat_title' WHERE category_id = $edit_category";
        $result_update = mysqli_query($conn, $update_category);
        if ($result_update) {
            echo "<script>alert('Category updated successfully')</script>";
            echo "<script>window.open('index.php', '_self')</script>";
        }
    }
}

?>