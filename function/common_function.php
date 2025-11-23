<?php
// Include connect file
// include('../includes/connect.php');

// Function to get products for Index
// function getProducts(){
//     global $conn; // needed for separated file

//     // Check if category and brand are not set
//     if (!isset($_GET['category']) && !isset($_GET['brand'])) {
//         $select_query = "SELECT * FROM `products` ORDER BY RAND() LIMIT 0,9";
//         $result_query = mysqli_query($conn, $select_query);

//         while ($row = mysqli_fetch_assoc($result_query)) {
//             $product_id = $row['product_id'];
//             $product_title = $row['product_title'];
//             $product_description = $row['product_description'];
//             $product_price = $row['product_price'];
//             $product_image1 = $row['product_image1'];
//             echo "<div class='col-md-4 mb-2'>
//                     <div class='card'>
//                         <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
//                         <div class='card-body'>
//                             <h5 class='card-title'>$product_title</h5>
//                             <p class='card-text'>$product_description</p>
//                             <p class='card-text'>$product_price</p>
//                             <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
//                             <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
//                         </div>
//                     </div>
//                 </div>";
//         }
//     }
// }

function getProducts(){
    global $conn; // needed for separated file

    // Check if category and brand are not set
    if (!isset($_GET['category']) && !isset($_GET['brand'])) {
        $select_query = "SELECT p.* FROM `products` p INNER JOIN (SELECT product_id FROM `products` ORDER BY RAND() LIMIT 9) AS sub ON p.product_id = sub.product_id ORDER BY RAND()";
        $result_query = mysqli_query($conn, $select_query);

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_price = $row['product_price'];
            $product_image1 = $row['product_image1'];
            echo "<div class='col-md-4 mb-2'>
                    <div class='card'>
                        <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
                        <div class='card-body'>
                            <h5 class='card-title'>$product_title</h5>
                            <p class='card-text'>$product_description</p>
                            <p class='card-text'>$product_price</p>
                            <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                        </div>
                    </div>
                </div>";
        }
    }
}





// Function to get all products for display all
function getAllProducts(){
    global $conn;

    // Check if category and brand are not set
    if (!isset($_GET['category']) && !isset($_GET['brand'])) {
        $select_query = "SELECT * FROM `products` ORDER BY RAND()";
        $result_query = mysqli_query($conn, $select_query);

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_price = $row['product_price'];
            $product_image1 = $row['product_image1'];
            echo "<div class='col-md-4 mb-2'>
                    <div class='card'>
                        <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
                        <div class='card-body'>
                            <h5 class='card-title'>$product_title</h5>
                            <p class='card-text'>$product_description</p>
                            <p class='card-text'>$product_price</p>
                            <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                        </div>
                    </div>
                </div>";
        }
    }
}

// Function to display brands in side nav
function getBrands(){
    global $conn;
    $select_brands = "SELECT * FROM `brands`";
    $result_brands = mysqli_query($conn, $select_brands);
    
    while ($row_data = mysqli_fetch_assoc($result_brands)) {
        $brand_title = $row_data['brand_title'];
        $brand_id = $row_data['brand_id'];
        echo  "<li class='nav-item'>
        <a href='index.php?brand=$brand_id' class='nav-link text-light'>$brand_title</a>
        </li>";
    }
}

// Function to display categories in side nav
function getCategories(){
    global $conn;
    $select_categories = "SELECT * FROM `categories`";
    $result_categories = mysqli_query($conn, $select_categories);
    
    while ($row_data = mysqli_fetch_assoc($result_categories)) {
        $category_title = $row_data['category_title'];
        $category_id = $row_data['category_id'];
        echo  "<li class='nav-item'>
        <a href='index.php?category=$category_id' class='nav-link text-light'>$category_title</a>
        </li>";
    }
}

// Function to get unique categories based on selected category
function getUniqueCategory(){
    global $conn;

    if (isset($_GET['category'])) {
        $category_id = $_GET['category'];

        $select_query = "SELECT * FROM `products` WHERE category_id = $category_id GROUP BY product_id";
        $result_query = mysqli_query($conn, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);

        if ($num_of_rows == 0) {
            echo "<h2 class='text-center text-danger'>No Stock For This Category</h2>";
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_price = $row['product_price'];
            $product_image1 = $row['product_image1'];
            echo "<div class='col-md-4 mb-2'>
                    <div class='card'>
                        <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
                        <div class='card-body'>
                            <h5 class='card-title'>$product_title</h5>
                            <p class='card-text'>$product_description</p>
                            <p class='card-text'>$product_price</p>
                            <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                        </div>
                    </div>
                </div>";
        }
    }
}

// Function to get unique brands based on selected brand
function getUniqueBrand(){
    global $conn;

    if (isset($_GET['brand'])) {
        $brand_id = $_GET['brand'];

        $select_query = "SELECT * FROM `products` WHERE brand_id = $brand_id GROUP BY product_id";
        $result_query = mysqli_query($conn, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);

        if ($num_of_rows == 0) {
            echo "<h2 class='text-center text-danger'>This brand is not available for service</h2>";
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_price = $row['product_price'];
            $product_image1 = $row['product_image1'];
            echo "<div class='col-md-4 mb-2'>
                    <div class='card'>
                        <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
                        <div class='card-body'>
                            <h5 class='card-title'>$product_title</h5>
                            <p class='card-text'>$product_description</p>
                            <p class='card-text'>$product_price</p>
                            <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                        </div>
                    </div>
                </div>";
        }
    }
}


// Function to search for products
function searchProduct(){
    global $conn;

    if (isset($_GET['search_data_product'])) {
        $search_data_value = $_GET['search_data'];
        $search_query = "SELECT * FROM  `products` WHERE product_keywords LIKE '%$search_data_value%'";
        $result_query = mysqli_query($conn, $search_query);
        $num_of_rows = mysqli_num_rows($result_query);

        if ($num_of_rows == 0) {
            echo "<h2 class='text-center'>There are no products matching the word '$search_data_value'</h2>";
        }

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_price = $row['product_price'];
            $product_image1 = $row['product_image1'];
            echo "<div class='col-md-4 mb-2'>
                    <div class='card'>
                        <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
                        <div class='card-body'>
                            <h5 class='card-title'>$product_title</h5>
                            <p class='card-text'>$product_description</p>
                            <p class='card-text'>$product_price</p>
                            <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                        </div>
                    </div>
                </div>";
        }
    }
}

// Function to view product details
function viewDetails() {
    global $conn;

    // Condition to check isset or not
    if (isset($_GET['product_id'])) {
        if (!isset($_GET['category']) && !isset($_GET['brand'])) {
            $product_id = $_GET['product_id'];
            $select_query = "SELECT * FROM `products` WHERE product_id = $product_id";
            $result_query = mysqli_query($conn, $select_query);

            while ($row = mysqli_fetch_assoc($result_query)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image1 = $row['product_image1'];
                $product_image2 = $row['product_image2'];
                $product_image3 = $row['product_image3'];
                echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='admin_area/product_images/$product_image1' class='card-img-top' alt='...'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <a href='index.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                                <a href='index.php' class='btn btn-secondary'>Go Home</a>
                            </div>
                        </div>
                    </div>
                    <div class='col-md-8'>
                        <div class='row'>
                            <div class='col-md-12'>
                                <h4 class='text-center text-dark mb-5'>Related products</h4>
                            </div>
                            <div class='col-md-6'>
                                <img src='admin_area/product_images/$product_image2' class='card-img-top' alt='$product_title'>
                            </div>
                            <div class='col-md-6'>
                                <img src='admin_area/product_images/$product_image3' class='card-img-top' alt='$product_title'>
                            </div>
                        </div>
                    </div>";
            }
        }
    }
}

// Function to get IP address
function getIPAddress() {  
    //whether ip is from the share internet  
    if(!empty($_SERVER['HTTP_CLIENT_IP'])) {  
        $ip = $_SERVER['HTTP_CLIENT_IP'];  
    }  
    //whether ip is from the proxy  
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {  
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];  
    }  
    //whether ip is from the remote address  
    else{  
        $ip = $_SERVER['REMOTE_ADDR'];  
    }  
    return $ip;  
}

// Function for adding items to the cart
function cart() {
    if (isset($_GET['add_to_cart'])) {
        global $conn; 
        $get_ip = getIPAddress();
        $get_product_id = $_GET['add_to_cart'];
        
        $select_query = "SELECT * FROM `cart_details` WHERE ip_address='$get_ip' AND product_id=$get_product_id";
        $result_query = mysqli_query($conn, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);

        if ($num_of_rows > 0) {
            echo "<script>alert('This Item is already present inside cart')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        } else {
            // Set quantity to 1 instead of 0
            $insert_query = "INSERT INTO `cart_details` (product_id, ip_address, quantity) VALUES ($get_product_id,'$get_ip', 1)";
            $result_query = mysqli_query($conn, $insert_query);
            
            if ($result_query) {
                echo "<script>alert('Item is added to cart')</script>";
                echo "<script>window.open('index.php','_self')</script>";
            }
        }
    }
}

// Function to get cart item numbers
function cartItem() {
    if (isset($_GET['add_to_cart'])) {
        global $conn; 
        $get_ip = getIPAddress();
        $select_query="SELECT * FROM `cart_details` WHERE ip_address='$get_ip'";
        $result_query = mysqli_query($conn, $select_query);
        $count_cart_items = mysqli_num_rows($result_query);
    } else {
        global $conn; 
        $get_ip = getIPAddress();
        $select_query="SELECT * FROM `cart_details` WHERE ip_address='$get_ip'";
        $result_query = mysqli_query($conn, $select_query);
        $count_cart_items = mysqli_num_rows($result_query);
    }
    echo $count_cart_items;
}



// Total price Function
    function totalCartPrice() {
    global $conn; 
    $get_ip = getIPAddress();
    $total_price = 0;
    $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip'";
    $result = mysqli_query($conn, $cart_query);
    
    while ($row = mysqli_fetch_array($result)) {
        $product_id = $row['product_id'];
        $quantity = ($row['quantity'] > 0) ? $row['quantity'] : 1; // Default to 1 if 0
        
        $select_products = "SELECT * FROM `products` WHERE product_id = '$product_id'";
        $result_products = mysqli_query($conn, $select_products);
        
        while ($row_product_price = mysqli_fetch_array($result_products)) {
            $product_price = $row_product_price['product_price'];
            $item_total = $product_price * $quantity;
            $total_price += $item_total;
        }
    }
    echo number_format($total_price, 2);
}




    // get user order details
    function get_user_order_details() {
        global $conn;
        $username = $_SESSION['username'];
        $get_details = "SELECT * FROM  `users` WHERE username = '$username'";
        $result_query = mysqli_query($conn, $get_details);
        while ($row_query = mysqli_fetch_array($result_query)) {
            $user_id = $row_query['user_id'];
            if (!isset($_GET['edit_account']) && !isset($_GET['my_orders']) && !isset($_GET['delete_account'])) {
                $get_orders = "SELECT * FROM `user_orders` WHERE user_id = $user_id AND order_status = 'pending'";
                $result_orders_query = mysqli_query($conn, $get_orders);
                $row_count = mysqli_num_rows($result_orders_query);
                if ($row_count > 0) {
                    echo "<h3 class = 'text-center text-success mt-5 mb-2'>You Have <span class = 'text-danger'>$row_count </span>pending orders</h3>
                    <p class = 'text-center text-success mt-2 mb-0'><a href='profile.php?my_orders'>Order details</a></p>";
                } else {
                    echo "<h3 class = 'text-center text-success mt-5 mb-2'>You Have <span class = 'text-danger'>0 </span> pending orders</h3>
                    <p class = 'text-center text-success mt-2 mb-0'><a href='../index.php'>Explore Product</a></p>";
                }
            }
        }
    }


    // Function to create order when user goes to checkout
function createOrder() {
    global $conn;
    
    if (!isset($_SESSION['username'])) {
        return false;
    }
    
    $username = $_SESSION['username'];
    $get_user = "SELECT * FROM `users` WHERE username = '$username'";
    $result = mysqli_query($conn, $get_user);
    $user_data = mysqli_fetch_assoc($result);
    $user_id = $user_data['user_id'];
    $user_ip = $user_data['user_ip'];
    
    // Check if user has items in cart
    $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$user_ip'";
    $cart_result = mysqli_query($conn, $cart_query);
    $cart_count = mysqli_num_rows($cart_result);
    
    if ($cart_count == 0) {
        return false; // No items in cart
    }
    
    // Calculate total amount and count products
    $total_amount = 0;
    $total_products = 0;
    
    while ($cart_row = mysqli_fetch_array($cart_result)) {
        $product_id = $cart_row['product_id'];
        $quantity = ($cart_row['quantity'] > 0) ? $cart_row['quantity'] : 1;
        
        $product_query = "SELECT product_price FROM `products` WHERE product_id = '$product_id'";
        $product_result = mysqli_query($conn, $product_query);
        $product_data = mysqli_fetch_array($product_result);
        
        $total_amount += ($product_data['product_price'] * $quantity);
        $total_products += $quantity;
    }
    
    // Generate invoice number
    $invoice_number = 'INV-' . time() . '-' . $user_id;
    
    // Insert order
    $insert_order = "INSERT INTO `user_orders` (user_id, amount, invoice_number, total_products, order_date, order_status) 
                     VALUES ('$user_id', '$total_amount', '$invoice_number', '$total_products', NOW(), 'Pending')";
    
    $order_result = mysqli_query($conn, $insert_order);
    
    if ($order_result) {
        $order_id = mysqli_insert_id($conn);
        
        // Insert into pending orders table
        $insert_pending = "INSERT INTO `orders_pending` (user_id, invoice_number, product_id, quantity, order_status) 
                          SELECT '$user_id', '$invoice_number', product_id, quantity, 'Pending' 
                          FROM `cart_details` WHERE ip_address = '$user_ip'";
        mysqli_query($conn, $insert_pending);
        
        return $order_id;
    }
    
    return false;
}
?>


