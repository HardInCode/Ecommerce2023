<?php
include('../includes/connect.php');
include('../function/common_function.php');
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment page</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../Css/Stylee.css">
</head>
<body>
    <?php
    $user_ip = getIPAddress();
    $get_user = "SELECT * FROM `users` WHERE user_ip = '$user_ip'";
    $result = mysqli_query($conn, $get_user);
    $run_query = mysqli_fetch_array($result);
    $user_id = $run_query['user_id'];
    
    // Check for existing recent order or create new one
    $get_order = "SELECT * FROM `user_orders` WHERE user_id = '$user_id' AND order_status = 'Pending' ORDER BY order_date DESC LIMIT 1";
    $order_result = mysqli_query($conn, $get_order);
    $order_data = mysqli_fetch_array($order_result);
    
    if (!$order_data) {
        // No pending order exists, create new one
        $order_id = createOrder();
        if (!$order_id) {
            echo "<div class='container-fluid my-3'>";
            echo "<h2 class='text-center text-danger'>No items in cart to create order</h2>";
            echo "<div class='text-center mt-3'>";
            echo "<a href='../index.php' class='bg-dark py-2 px-3 border-0 text-light text-decoration-none'>Continue Shopping</a>";
            echo "</div></div>";
            exit();
        }
    } else {
        $order_id = $order_data['order_id'];
    }
    ?>

    <div class="container-fluid my-3">
        <h2 class="text-center">Payment</h2>
        <!-- button -->
        <div class="mt-4 pt-2 mx-auto text-center">
            <?php if ($order_id): ?>
                <a href="confirm_payment.php?order_id=<?php echo $order_id; ?>" class="bg-dark py-2 px-3 border-0 text-light text-decoration-none">Pay now</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <?php else: ?>
                <span class="text-danger">Unable to create order. Please try again.</span><br><br>
            <?php endif; ?>
            <a href="order.php?user_id=<?php echo $user_id; ?>" class="bg-dark py-2 px-3 border-0 text-light text-decoration-none">Add into Pending list</a>
        </div>
    </div>
</body>
</html>