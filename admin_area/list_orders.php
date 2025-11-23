<h3 class="text-center text-success">All Order</h3>
<table class="table table-bordered mt-5 text-center">
    <thead class="bg-dark text-light">
        <?php 
        
        $get_orders = "SELECT u.username, o.* FROM `user_orders` AS o INNER JOIN `users` AS u ON o.user_id = u.user_id";
        $result = mysqli_query($conn, $get_orders);
        $row_count = mysqli_num_rows($result);
        

            if ($row_count == 0) {
                echo "<h2 class='text-danger text-center mt-5'>No orders yet</h2>";
            } else {
              echo "<table class='table table-bordered mt-5 text-center'>
        <thead class='bg-dark text-light'>
            <tr>
                <th>Sl no</th>
                <th>Amount</th>
                <th>Invoice Number</th>
                <th>Total Products</th>
                <th>Order Date</th>
                <th>Status</th>
                <th>User</th>
            </tr>
        </thead> 
        <tbody class='bg-secondary text-light'>";
            

                $number = 0;
                while ($row_data = mysqli_fetch_assoc($result)) {
                    $order_id = $row_data['order_id'];
                    $user_id = $row_data['user_id'];
                    $amount = $row_data['amount'];
                    $invoice_number = $row_data['invoice_number'];
                    $total_products = $row_data['total_products'];
                    $order_date = $row_data['order_date'];
                    $order_status = $row_data['order_status'];
                    $username = $row_data['username'];
                    $number++;

                    echo "<tr>
                            <td>$number</td>
                            <td>$amount</td>
                            <td>$invoice_number</td>
                            <td>$total_products</td>
                            <td>$order_date</td>
                            <td>$order_status</td>
                            <td>$username</td>
                       
                        </tr>";
                }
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
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="index.php?view_orders" class="text-light text-decoration-none">No</a></button>
        <button class="btn btn-dark text-light"><a href='index.php?delete_orders=<?php echo  $order_id ?> ' class="text-light text-decoration-none">Yes</a></button>
      </div>
    </div>
  </div>
</div>



<!-- columns delete ilangin ajha -->
<!-- <th>Delete</th> -->
<!-- <td><a href='index.php?delete_orders= php echo  $order_id ' type='button' class='' data-bs-toggle='modal' data-bs-target='#exampleModal'><i class='fa-solid fa-trash text-dark'></i></a></td> -->