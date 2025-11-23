<?php
// FIXED order.php - Complete Order Processing
include('../includes/connect.php');
include('../function/common_function.php');

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
} else {
    echo "<script>alert('User ID not provided'); window.location.href='../index.php';</script>";
    exit();
}

mysqli_begin_transaction($conn);

try {
    // Get user's IP address
    $get_ip_address = getIPAddress();
    
    // Check if cart has items
    $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip_address'";
    $result_cart = mysqli_query($conn, $cart_query);
    $count_products = mysqli_num_rows($result_cart);
    
    if ($count_products == 0) {
        echo "<script>alert('Your cart is empty'); window.location.href='../cart.php';</script>";
        exit();
    }
    
    // Calculate total price and prepare order data
    $total_price = 0;
    $cart_items = [];
    
    // Fetch all cart items
    while ($row_cart = mysqli_fetch_array($result_cart)) {
        $product_id = $row_cart['product_id'];
        $quantity = ($row_cart['quantity'] > 0) ? $row_cart['quantity'] : 1;
        
        // Get product details
        $select_product = "SELECT * FROM `products` WHERE product_id = '$product_id'";
        $result_product = mysqli_query($conn, $select_product);
        $row_product = mysqli_fetch_array($result_product);
        
        if ($row_product) {
            $product_price = $row_product['product_price'];
            $item_total = $product_price * $quantity;
            $total_price += $item_total;
            
            // Store cart item details
            $cart_items[] = [
                'product_id' => $product_id,
                'quantity' => $quantity,
                'price' => $product_price
            ];
        }
    }
    
    // Generate invoice number and set status
    $invoice_number = mt_rand(100000, 999999);
    $status = 'pending';
    
    // Insert main order
    $insert_orders = "INSERT INTO `user_orders` (user_id, amount, invoice_number, total_products, order_date, order_status) 
                      VALUES ('$user_id', '$total_price', '$invoice_number', '$count_products', NOW(), '$status')";
    $result_order = mysqli_query($conn, $insert_orders);
    
    if (!$result_order) {
        throw new Exception("Error creating order: " . mysqli_error($conn));
    }
    
    // Get the created order ID
    $order_id = mysqli_insert_id($conn);
    
    // Insert each cart item into pending orders with proper order_id reference
    foreach ($cart_items as $item) {
        $insert_pending = "INSERT INTO `orders_pending` (user_id, invoice_number, product_id, quantity, order_status, order_id) 
                           VALUES ('$user_id', '$invoice_number', '{$item['product_id']}', '{$item['quantity']}', '$status', '$order_id')";
        $result_pending = mysqli_query($conn, $insert_pending);
        
        if (!$result_pending) {
            throw new Exception("Error creating pending order: " . mysqli_error($conn));
        }
    }
    
    // Clear the cart after successful order creation
    $empty_cart = "DELETE FROM `cart_details` WHERE ip_address = '$get_ip_address'";
    $result_delete = mysqli_query($conn, $empty_cart);
    
    if (!$result_delete) {
        throw new Exception("Error clearing cart: " . mysqli_error($conn));
    }
    
    // Commit transaction
    mysqli_commit($conn);
    
    echo "<script>alert('Order submitted successfully! Order ID: $order_id');</script>";    
    echo "<script>window.open('profile.php?my_orders', '_self');</script>";
    
} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    echo "<script>alert('Error processing order: " . $e->getMessage() . "');</script>";
    echo "<script>window.location.href='../cart.php';</script>";
}
?>