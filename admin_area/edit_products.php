<?php

if (isset($_GET['edit_products'])) {
    $edit_id = $_GET['edit_products'];
    $get_data = "SELECT * FROM `products` WHERE product_id = $edit_id ";
    $result = mysqli_query($conn, $get_data);
    $row = mysqli_fetch_assoc($result);
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_keywords = $row['product_keywords'];
    $category_id = $row['category_id'];
    $brand_id = $row['brand_id'];
    $product_image1 = $row['product_image1'];
    $product_image2 = $row['product_image2'];
    $product_image3 = $row['product_image3'];
    $product_price = $row['product_price'];

    // fetching category name
    $select_category = "SELECT * FROM `categories` WHERE category_id = $category_id";
    $result_category = mysqli_query($conn, $select_category);
    $row_category = mysqli_fetch_assoc($result_category);
    $category_title = $row_category['category_title'];
    // fetching brand name
    $select_brand = "SELECT * FROM `brands` WHERE brand_id = $brand_id";
    $result_brand = mysqli_query($conn, $select_brand);
    $row_brand = mysqli_fetch_assoc($result_brand);
    $brand_title = $row_brand['brand_title'];
}

?>

<div class="container mt-5">
    <h1 class="text-center">Edit Products</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_title" class="form-label">Product Title</label>
            <input type="text" name="product_title" id="product_title" class="form-control" required="required"
                value="<?php echo htmlspecialchars($product_title) ?>">
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_desc" class="form-label">Product Description</label>
            <input type="text" name="product_desc" id="product_desc" class="form-control" required="required"
                value="<?php echo htmlspecialchars($product_description) ?>">
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_keywords" class="form-label">Product Keywords</label>
            <input type="text" name="product_keywords" id="product_keywords" class="form-control"
                required="required" value="<?php echo htmlspecialchars($product_keywords) ?>">
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_categories" class="form-label">Product Categories</label>
            <select name="product_category" class="form-select">
                <option value="<?php echo $category_id ?>"><?php echo htmlspecialchars($category_title) ?></option>
                <?php
                // fetching category name
                $select_category_all = "SELECT * FROM `categories`";
                $result_category_all = mysqli_query($conn, $select_category_all);
                while ($row_category_all = mysqli_fetch_assoc($result_category_all)) {
                    $category_title = htmlspecialchars($row_category_all['category_title']);
                    $category_id = $row_category_all['category_id'];
                    echo "<option value='$category_id'>$category_title</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_brands" class="form-label">Product Brands</label>
            <select name="product_brand" class="form-select">
                <option value="<?php echo $brand_id ?>"><?php echo htmlspecialchars($brand_title) ?></option>
                <?php
                // fetching category name
                $select_brand_all = "SELECT * FROM `brands`";
                $result_brand_all = mysqli_query($conn, $select_brand_all);
                while ($row_brand_all = mysqli_fetch_assoc($result_brand_all)) {
                    $brand_title = htmlspecialchars($row_brand_all['brand_title']);
                    $brand_id = $row_brand_all['brand_id'];
                    echo "<option value='$brand_id'>$brand_title</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_image1" class="form-label">Product Image1</label>
            <div class="d-flex">
                <input type="file" name="product_image1" id="product_image1" class="form-control w-90 m-auto"
                    required="required">
                <img src="product_images/<?php echo htmlspecialchars($product_image1) ?>" alt="" srcset=""
                    class="product_img">
            </div>
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_image2" class="form-label">Product Image2</label>
            <div class="d-flex">
                <input type="file" name="product_image2" id="product_image2" class="form-control w-90 m-auto"
                    required="required">
                <img src="product_images/<?php echo htmlspecialchars($product_image2) ?>" alt="" srcset=""
                    class="product_img">
            </div>
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_image3" class="form-label">Product Image3</label>
            <div class="d-flex">
                <input type="file" name="product_image3" id="product_image3" class="form-control w-90 m-auto"
                    required="required">
                <img src="product_images/<?php echo htmlspecialchars($product_image3) ?>" alt="" srcset=""
                    class="product_img">
            </div>
        </div>
        <div class="form-outline w-50 m-auto mb-4">
            <label for="product_price" class="form-label">Product Price</label>
            <input type="text" name="product_price" id="product_price" class="form-control" required="required"
                value="<?php echo htmlspecialchars($product_price) ?>">
        </div>
        <div class="text-center">
            <input type="submit" value="Update Product" name="edit_product" class="btn btn-dark text-light px-3 mb-3">
        </div>
    </form>
</div>

<?php

if (isset($_POST['edit_product'])) {
    $product_title = mysqli_real_escape_string($conn, $_POST['product_title']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_desc']);
    $product_keywords = mysqli_real_escape_string($conn, $_POST['product_keywords']);
    $product_category = $_POST['product_category'];
    $product_brand = $_POST['product_brand'];
    $product_price = $_POST['product_price'];
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'];
    $product_image3 = $_FILES['product_image3']['name'];

    $temp_image1 = $_FILES['product_image1']['tmp_name'];
    $temp_image2 = $_FILES['product_image2']['tmp_name'];
    $temp_image3 = $_FILES['product_image3']['tmp_name'];

    // checking for fields empty or not
    if ($product_title == '' || $product_description == '' || $product_keywords == '' || $product_category == '' || $product_brand == '' || $product_image1 == '' || $product_image2 == '' || $product_image3 == '' || $product_price == '') {
        echo "<script>alert('Please fill all the fields')</script>";

    } else {
        move_uploaded_file($temp_image1, "product_images/$product_image1");
        move_uploaded_file($temp_image2, "product_images/$product_image2");
        move_uploaded_file($temp_image3, "product_images/$product_image3");

        // update query
        $update_product = "UPDATE `products` SET product_title = '$product_title', product_description = '$product_description', product_keywords = '$product_keywords', category_id = '$product_category', brand_id = '$product_brand', product_image1 = '$product_image1', product_image2 = '$product_image2', product_image3 = '$product_image3', product_price = '$product_price', add_date = NOW() WHERE product_id = $edit_id";

        $result_update = mysqli_query($conn, $update_product);
        if ($result_update) {
            echo "<script>alert('Product updated successfully')</script>";
            echo "<script>window.open('index.php', '_self')</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

?>
