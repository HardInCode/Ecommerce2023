<!-- connect file -->
<?php
include('includes/connect.php');
include('function/common_function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Details</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="Css/Stylee.css">
    <style>
        .cart_img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }
        .navbar-toggler-icon {
            background-color: white;
            border-radius: 5px
        }

        .navbar-toggler {
            border-color: white;
        }

        .navbar-toggler:focus,
        .navbar-toggler:hover {
            background-color: white; 
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="container-fluid p-0">
        <!-- First Navbar -->
        <nav class="navbar navbar-expand-lg bg-dark ">
            <div class="container-fluid">
                <img src="images/Logo-removebgWhite.png" alt="Logo" class="Logo">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item ">
                            <a class="nav-link active text-light" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="display_all.php">Products</a>
                        </li>
                        <?php
                        if (isset($_SESSION['username'])) {
                            echo " <li class='nav-item'>
                            <a class='nav-link text-light' href='users_area/profile.php'>My Account</a>
                        </li>";
                        } else {
                            echo " <li class='nav-item'>
                            <a class='nav-link text-light' href='users_area/users_registration.php'>Register</a>
                        </li>";
                        }
                        ?>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><sup> <?php cartItem(); ?></sup></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">Total Price: $<?php totalCartPrice(); ?></a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- calling cart function -->
        <?php cart(); ?>

        <!-- Second Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
            <?php
                if (!isset($_SESSION['username'])) {
                    echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome Guest</a>
                </li>";
                } else {
                    echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome ". $_SESSION['username']."</a>
                </li>";
                }

                if (!isset($_SESSION['username'])) {
                    echo "<li class='nav-item'>
                    <a class='nav-link' href='users_area/users_login.php'>Login</a>
                </li>";
                } else {
                    echo "<li class='nav-item'>
                    <a class='nav-link' href='users_area/logout.php'>Logout</a>
                </li>";
                }
                ?>
            </ul>
        </nav>

        <!-- Third Section -->
        <div class="bg-light">
            <h3 class="text-center">Hard-in Store</h3>
            <p class="text-center">Communication is the heart of e-commerce and community</p>
        </div>

        <!-- Cart Processing Functions -->
        <?php
        // Handle cart updates
        if (isset($_POST['update_cart'])) {
            $get_ip = getIPAddress();
            if (isset($_POST['qty']) && isset($_POST['product_id'])) {
                $quantities = $_POST['qty'];
                $product_ids = $_POST['product_id'];
                
                foreach ($product_ids as $index => $product_id) {
                    $quantity = (int)$quantities[$index];
                    if ($quantity > 0) {
                        $update_cart = "UPDATE `cart_details` SET quantity = $quantity WHERE ip_address = '$get_ip' AND product_id = $product_id";
                        mysqli_query($conn, $update_cart);
                    }
                }
                echo "<script>window.location.href='cart.php';</script>";
            }
        }

        // Handle cart item removal
        if (isset($_POST['remove_cart'])) {
            if (isset($_POST['removeItem']) && !empty($_POST['removeItem'])) {
                foreach ($_POST['removeItem'] as $remove_id) {
                    $delete_query = "DELETE FROM `cart_details` WHERE product_id = $remove_id";
                    mysqli_query($conn, $delete_query);
                }
                echo "<script>alert('Selected items removed from cart');</script>";
                echo "<script>window.location.href='cart.php';</script>";
            } else {
                echo "<script>alert('Please select items to remove');</script>";
            }
        }

        // Handle navigation
        if (isset($_POST['continue_shopping'])) {
            echo "<script>window.location.href='index.php';</script>";
        } 
        if (isset($_POST['checkout'])) {
            echo "<script>window.location.href='users_area/checkout.php';</script>";
        }
        ?>

        <!-- Fourth Section - Cart Table -->
        <div class="container">
            <div class="row">
                <form action="" method="post">
                    <table class="table table-bordered text-center">
                        <tbody>
                            <?php
                            $get_ip = getIPAddress();
                            $total_price = 0;
                            $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip'";
                            $result = mysqli_query($conn, $cart_query);
                            $result_count = mysqli_num_rows($result);
                            
                            if ($result_count > 0) {
                                echo "<thead>
                                    <tr>
                                        <th>Product Title</th>
                                        <th>Product Image</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total Price</th>
                                        <th>Update</th>
                                        <th>Remove</th>
                                    </tr> 
                                </thead>";
                                
                                $row_number = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $product_id = $row['product_id'];
                                    $cart_quantity = ($row['quantity'] > 0) ? $row['quantity'] : 1;
                                    
                                    $select_products = "SELECT * FROM `products` WHERE product_id = '$product_id'";
                                    $result_products = mysqli_query($conn, $select_products);
                                    
                                    while ($row_product = mysqli_fetch_array($result_products)) {
                                        $product_title = $row_product['product_title'];
                                        $product_image1 = $row_product['product_image1'];
                                        $product_price = $row_product['product_price'];
                                        $item_total = $product_price * $cart_quantity;
                                        $total_price += $item_total;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product_title); ?></td>
                                <td><img src="admin_area/product_images/<?php echo htmlspecialchars($product_image1); ?>" alt="" class="cart_img"></td>
                                <td>
                                    <input type="number" name="qty[]" value="<?php echo $cart_quantity; ?>" min="1" class="form-control" style="width: 80px; display: inline-block;">
                                    <input type="hidden" name="product_id[]" value="<?php echo $product_id; ?>">
                                </td>
                                <td>$<?php echo number_format($product_price, 2); ?></td>
                                <td>$<?php echo number_format($item_total, 2); ?></td>
                                <td>
                                    <input type="submit" value="Update" class="btn btn-dark btn-sm" name="update_cart">
                                </td>
                                <td>
                                    <input type="checkbox" name="removeItem[]" value="<?php echo $product_id; ?>">
                                </td>
                            </tr>
                            <?php 
                                    }
                                    $row_number++;
                                }
                            } else {
                                echo "<tr><td colspan='7'><h2 class='text-center text-danger'>Cart is empty</h2></td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                    <!-- Cart Actions -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <?php if ($result_count > 0): ?>
                            <h4>Subtotal: <strong>$<?php echo number_format($total_price, 2); ?></strong></h4>
                            <div>
                                <input type="submit" value="Remove Selected" class="btn btn-danger" name="remove_cart">
                                <input type="submit" value="Continue Shopping" class="btn btn-dark mx-2" name="continue_shopping">
                                <input type="submit" value="Checkout" class="btn btn-success" name="checkout">
                            </div>
                        <?php else: ?>
                            <input type="submit" value="Continue Shopping" class="btn btn-dark" name="continue_shopping">
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Last Section --> 
        <!-- Include footer -->
        <?php include('includes/footer.php'); ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>