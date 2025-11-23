<?php
include('../includes/connect.php');
@session_start();

if (isset($_POST['insert_product'])) {
    $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $product_keywords = mysqli_real_escape_string($conn, $_POST['product_keywords']);
    $product_category = mysqli_real_escape_string($conn, $_POST['product_category']);
    $product_brand = mysqli_real_escape_string($conn, $_POST['product_brand']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    
    // Check if the admin_id session variable is set
    if (!isset($_SESSION['admin_id'])) {
        echo "<script>alert('Admin session not set')</script>";
        exit(); // Exit the script if admin session is not set
    }
    
    $admin_id = $_SESSION['admin_id']; 
    $product_status = 'true';

    // Accessing images
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'];
    $product_image3 = $_FILES['product_image3']['name'];
    
    // Accessing image temporary names
    $temp_image1 = $_FILES['product_image1']['tmp_name'];
    $temp_image2 = $_FILES['product_image2']['tmp_name'];
    $temp_image3 = $_FILES['product_image3']['tmp_name'];

    // Check if any field is empty
    if ($product_title == '' || $description == '' || $product_keywords == '' || $product_category == '' || $product_brand == '' || $product_price == '' || $product_image1 == '' || $product_image2 == '' || $product_image3 == '') {
        echo "<script>alert('Please fill all the available fields')</script>";
        exit();
    } else {
        // Move uploaded images to destination folder
        move_uploaded_file($temp_image1, "product_images/$product_image1");
        move_uploaded_file($temp_image2, "product_images/$product_image2");
        move_uploaded_file($temp_image3, "product_images/$product_image3");

        // Insert query
        $insert_products = "INSERT INTO products (product_title, product_description, product_keywords, category_id, brand_id, product_image1, product_image2, product_image3, product_price, add_date, status, admin_id) VALUES ('$product_title', '$description', '$product_keywords', '$product_category', '$product_brand', '$product_image1',  '$product_image2',  '$product_image3', '$product_price', NOW(), '$product_status', $admin_id)";

        $result_query = mysqli_query($conn, $insert_products);
        if ($result_query) {
            echo "<script>alert('Successfully inserted the product')</script>";
        } else {
            echo "<script>alert('Failed to insert the product')</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products-Admin Dashboard</title>
     <!-- bootstrap CSS link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
     <!-- font awsome link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- css -->
    <link rel="stylesheet" href="../Css/Style.css">
</head>
<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Insert Product</h1>
        <!-- form -->
        <!-- title -->
        <form action="" method="post" enctype="multipart/form-data"> 
            <!-- enctype atribute is necessary to insert data not related to text like image-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_title" class="form-label">Product title</label>
                <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter Product title" autocomplete="off" required="required">
            </div>

            <div class="form-outline mb-4 w-50 m-auto">
                <label for="description" class="form-label">Product description</label>
                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Product description" autocomplete="off" required="required">
            </div>

            <!-- keyword -->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="keywords" class="form-label">Product keywords</label>
                <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="Enter keywords" autocomplete="off" required="required">
            </div>

            <!-- categories -->
            <div class="form-outline mb-4 w-50 m-auto">
                <select name="product_category" id="" class="form-select">
                    <option value="">Select a Category</option>
                    <?php
                        $select_query="SELECT * FROM categories";
                        $result_query=mysqli_query($conn, $select_query);
                        while ($row=mysqli_fetch_assoc($result_query)) {
                            $category_title=$row['category_title'];
                            $category_id=$row['category_id'];
                            echo "<option value='$category_id'>$category_title</option>";
                        }
                    ?>
              
                </select>
            </div>

            <!-- brands -->
            <div class="form-outline mb-4 w-50 m-auto">
                <select name="product_brand" id="product_brand" class="form-select">
                    <option value="">Select a Brand</option>
                    <?php
                        $select_query="SELECT * FROM brands";
                        $result_query=mysqli_query($conn, $select_query);
                        while ($row=mysqli_fetch_assoc($result_query)) {
                            $brand_title=$row['brand_title'];
                            $brand_id=$row['brand_id'];
                            echo "<option value='$brand_id'>$brand_title</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- image 1 -->
             <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_image1" class="form-label">ProductImage 1</label>
                <input type="file" name="product_image1" id="product_image1" class="form-control" required="required">
            </div>
            <!-- image 2 -->
             <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_image2" class="form-label">ProductImage 2</label>
                <input type="file" name="product_image2" id="product_image2" class="form-control" required="required">
            </div>
            <!-- image 3 -->
             <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_image3" class="form-label">ProductImage 3</label>
                <input type="file" name="product_image3" id="product_image3" class="form-control" required="required">
            </div>

             <!-- Price -->
             <div class="form-outline mb-4 w-50 m-auto">
                <label for="price" class="form-label">Product price</label>
                <input type="text" name="product_price" id="product_price" class="form-control" placeholder="Enter product price" autocomplete="off" required="required">
            </div>

             <!-- Submit -->
             <div class="form-outline mb-4 w-50 m-auto">
                <input type="submit" name="insert_product" class="btn btn-dark text-light mb-3 px-3" value="Insert Product">
            </div>
        </form>
    </div>
</body>
</html>
