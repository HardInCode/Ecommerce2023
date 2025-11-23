<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product</title>
   
</head>
<body>
    <h3 class="text-center text-success">All Products</h3>

    <table class="table table-bordered mt-5">
        <thead class="bg-dark text-light">
            <tr class="text-center">
                <th>Product ID</th>
                <th>Product Title</th>
                <th>Product Image</th>
                <th>Product Price</th>
                <th>Total Sold</th>
                <!-- <th>Status</th> -->
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody class="bg-secondary text-light">
          <?php
            $number = 0;
            $get_products = "SELECT * FROM `products`";
            $result = mysqli_query($conn, $get_products);
            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_image1 = $row['product_image1'];
                $product_price = $row['product_price'];
                // $status = $row['status'];
                $number++;
            ?>
            <tr class='text-center'>
                <td><?php echo $number; ?></td>
                <td><?php echo $product_title; ?></td>
                <td><img src='product_images/<?php echo $product_image1; ?>' class='product_img'/></td>
                <td><?php echo $product_price; ?></td>
                <td>
                    <?php
                    $get_count = "SELECT * FROM `orders_pending` WHERE product_id = $product_id";
                    $result_count = mysqli_query($conn, $get_count);
                    $row_count = mysqli_num_rows($result_count);
                    echo $row_count;
                    ?>
                </td>
                <!-- <td> php echo $status; </td> -->
                <td><a href='index.php?edit_products=<?php echo  $product_id ?>'><i class='fa-solid fa-pen-to-square text-dark'></i></a></td>
                <td><a href='index.php?delete_products=<?php echo  $product_id ?>' type="button" class="" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class='fa-solid fa-trash text-dark'></i></a></td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
       
      <div class="modal-body">
        <h4>Delete this?</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="index.php?view_products" class="text-light text-decoration-none">No</a></button>
        <button class="btn btn-dark text-light"><a href='index.php?delete_products=<?php echo  $product_id ?> ' class="text-light text-decoration-none">Yes</a></button>
      </div>
    </div>
  </div>
</div>

</body>
</html>

