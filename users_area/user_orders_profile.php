<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-confirm {
            background-color: #28a745;
            color: white;
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
        }
        .btn-confirm:hover {
            background-color: #218838;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h3 class="text-success">All My Orders</h3>
    <table class="table table-bordered mt-5">
        <thead class="bg-dark text-light">
            <tr>
                <th>Sl no</th>
                <th>Amount ($)</th>
                <th>Total Products</th>
                <th>Invoice Number</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody class="bg-light">
            <?php
            if (!isset($_SESSION['username'])) {
                echo "<tr><td colspan='7' class='text-center text-danger'>Please login to view orders</td></tr>";
            } else {
                $username = $_SESSION['username'];
                $get_user = "SELECT * FROM `users` WHERE username = '$username'";
                $result = mysqli_query($conn, $get_user);
                $row_fetch = mysqli_fetch_assoc($result);
                $user_id = $row_fetch['user_id'];

                $get_order_details = "SELECT * FROM `user_orders` WHERE user_id = '$user_id' ORDER BY order_date DESC";
                $result_orders = mysqli_query($conn, $get_order_details);
                $number = 1;
                
                if (mysqli_num_rows($result_orders) == 0) {
                    echo "<tr><td colspan='7' class='text-center text-info'>No orders found. <a href='../index.php'>Start shopping!</a></td></tr>";
                } else {
                    while ($row_orders = mysqli_fetch_assoc($result_orders)) {
                        $order_id = $row_orders['order_id'];
                        $amount = $row_orders['amount'];
                        $invoice_number = $row_orders['invoice_number'];
                        $total_products = $row_orders['total_products'];
                        $order_date = date('Y-m-d H:i', strtotime($row_orders['order_date']));
                        $order_status = $row_orders['order_status'];

                        // Determine status display and styling
                        if ($order_status == 'Complete') {
                            $status_display = '<span class="badge bg-success">Complete</span>';
                            $action_button = '<span class="text-success">✓ Paid</span>';
                        } else {
                            $status_display = '<span class="badge bg-warning">Pending</span>';
                            $action_button = '<a href="confirm_payment.php?order_id='.$order_id.'" class="btn-confirm">Pay Now</a>';
                        }
                        
                        echo "<tr>
                                <td><strong>$number</strong></td>
                                <td>$" . number_format($amount, 2) . "</td>
                                <td>$total_products</td>
                                <td>$invoice_number</td>
                                <td>$order_date</td>
                                <td>$status_display</td>
                                <td>$action_button</td>
                              </tr>";
                        $number++;
                    }
                }
            }
            ?>
        </tbody>
    </table>
    
    <?php if (isset($_SESSION['username'])): ?>
    <div class="mt-4">
        <a href="../index.php" class="btn btn-primary">Continue Shopping</a>
        <a href="profile.php" class="btn btn-secondary">Back to Profile</a>
    </div>
    <?php endif; ?>
</body>
</html>