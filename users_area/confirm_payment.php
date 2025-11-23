<?php
include('../includes/connect.php');
include('../function/common_function.php');
session_start();

// Initialize variables
$invoice_number = '';
$amount = '';
$user_id = '';
$order_id = '';

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    $select_data = "SELECT * FROM `user_orders` WHERE order_id = '$order_id'";
    $result = mysqli_query($conn, $select_data);
    $row_fetch = mysqli_fetch_assoc($result);
    
    if ($row_fetch) {
        $invoice_number = $row_fetch['invoice_number'];
        $user_id = $row_fetch['user_id'];
        
        // Calculate total amount from order items (same logic as cart total)
        $total_price = 0;
        $order_items_query = "SELECT * FROM `orders_pending` WHERE order_id = '$order_id'";
        $order_result = mysqli_query($conn, $order_items_query);
        
        while ($order_row = mysqli_fetch_array($order_result)) {
            $order_product_id = $order_row['product_id'];
            $order_quantity = ($order_row['quantity'] > 0) ? $order_row['quantity'] : 1;
            
            $select_products = "SELECT * FROM `products` WHERE product_id = '$order_product_id'";
            $result_products = mysqli_query($conn, $select_products);
            
            while ($row_product = mysqli_fetch_array($result_products)) {
                $product_price = $row_product['product_price'];
                $item_total = $product_price * $order_quantity;
                $total_price += $item_total;
            }
        }
        
        // Set calculated amount as default, but allow user to modify
        $amount = number_format($total_price, 2);
        
    } else {
        echo "<script>alert('Order not found'); window.location.href='profile.php?my_orders';</script>";
        exit();
    }
} else {
    echo "<script>alert('No order ID provided'); window.location.href='profile.php?my_orders';</script>";
    exit();
}

if (isset($_POST['confirm_payment'])) {
    $invoice_number = $_POST['invoice_number'];
    $amount = $_POST['amount'];
    $payment_mode = $_POST['payment_mode'];

    // Validate that we have all required data
    if (empty($user_id) || empty($order_id) || empty($payment_mode) || empty($amount)) {
        echo "<script>alert('Missing payment information'); window.location.href='profile.php?my_orders';</script>";
        exit();
    }

    // Validate amount is numeric and positive
    if (!is_numeric($amount) || $amount <= 0) {
        echo "<script>alert('Please enter a valid amount'); window.history.back();</script>";
        exit();
    }

    // Format amount to 2 decimal places
    $amount = number_format(floatval($amount), 2);

    mysqli_begin_transaction($conn);
    
    try {
        // Insert payment information
        $insert_query = "INSERT INTO `user_payments` (user_id, order_id, invoice_number, amount, method_id) 
                         VALUES ('$user_id', '$order_id', '$invoice_number', '$amount', '$payment_mode')";
        $result = mysqli_query($conn, $insert_query);
        
        if (!$result) {
            throw new Exception("Error processing payment: " . mysqli_error($conn));
        }
        
        // Update order status to Complete
        $update_orders = "UPDATE `user_orders` SET order_status = 'Complete' WHERE order_id = '$order_id'";
        $update_result = mysqli_query($conn, $update_orders);
        
        if (!$update_result) {
            throw new Exception("Error updating order status: " . mysqli_error($conn));
        }
        
        // Update pending orders status
        $update_pending = "UPDATE `orders_pending` SET order_status = 'Complete' WHERE order_id = '$order_id'";
        $pending_result = mysqli_query($conn, $pending_result);
        
        if (!$pending_result) {
            throw new Exception("Error updating pending orders: " . mysqli_error($conn));
        }
        
        // CLEAR CART ITEMS AFTER SUCCESSFUL PAYMENT
        // Get user's IP address to clear their cart
        $get_user_query = "SELECT user_ip FROM `users` WHERE user_id = '$user_id'";
        $user_result = mysqli_query($conn, $get_user_query);
        $user_data = mysqli_fetch_assoc($user_result);
        
        if ($user_data) {
            $user_ip = $user_data['user_ip'];
            $clear_cart = "DELETE FROM `cart_details` WHERE ip_address = '$user_ip'";
            $clear_result = mysqli_query($conn, $clear_cart);
            
            if (!$clear_result) {
                throw new Exception("Error clearing cart: " . mysqli_error($conn));
            }
        }
        
        mysqli_commit($conn);
        
        echo "<h3 class='text-center text-success'>Payment completed successfully! Your cart has been cleared.</h3>";
        echo "<script>setTimeout(function(){ window.location.href='profile.php?my_orders'; }, 2000);</script>";
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='profile.php?my_orders';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../Css/Stylee.css">
</head>
<body class="bg-secondary">
    <div class="container my-5">
        <h1 class="text-center text-light">Confirm Payment</h1>
        <form action="" method="post">
            <div class="form-outline my-4 text-center w-50 m-auto">
                <label for="invoice_number" class="text-light">Invoice Number</label>
                <input type="text" name="invoice_number" id="invoice_number" class="form-control w-50 m-auto" value="<?php echo htmlspecialchars($invoice_number); ?>" readonly>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <label for="amount" class="text-light">Amount ($)</label>
                <input type="number" name="amount" id="amount" class="form-control w-50 m-auto" 
                       value="<?php echo htmlspecialchars($amount); ?>" 
                       step="0.01" min="0.01" placeholder="Enter amount" required>
                <small class="text-light">You can modify the amount as needed</small>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <label for="payment_mode" class="text-light">Payment Method</label>
                <select name="payment_mode" id="payment_mode" class="form-select w-50 m-auto" required>
                    <option value="">Select a Method</option>
                    <?php
                        $select_query = "SELECT * FROM `payment_method`";
                        $result_query = mysqli_query($conn, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {
                            $method_title = $row['method_title'];
                            $method_id = $row['method_id'];
                            echo "<option value='" . htmlspecialchars($method_id) . "'>" . htmlspecialchars($method_title) . "</option>";
                        }
                    ?>
                </select>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <input type="submit" value="Confirm Payment" class="bg-success text-light py-2 px-4 border-0 rounded" name="confirm_payment"> 
                <a href="profile.php?my_orders" class="bg-dark text-light py-2 px-4 border-0 rounded text-decoration-none mx-2">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>