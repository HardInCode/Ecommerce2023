<h3 class="text-center text-success">All Payments</h3>
<table class="table table-bordered mt-5 text-center">
    <thead class="bg-dark text-light">
        <?php 
        
        $get_payments = "SELECT u.username, p.* FROM `user_payments` AS p INNER JOIN `users` AS u ON p.user_id = u.user_id";
        $result = mysqli_query($conn, $get_payments);
        $row_count = mysqli_num_rows($result);
        

            if ($row_count == 0) {
                echo "<h2 class='text-danger text-center mt-5'>No payments yet</h2>";
            } else {
              echo " <tr>
                    <th>Sl no</th>
                    <th>Invoice Number</th>
                    <th>Amount</th>
                    <th>Payment method id</th>
                    <th>Order Date</th>
                    <th>User</th>
                    <th>Delete</th>
                </tr>
            </thead> 
            <tbody class='bg-secondary text-light'>";
            

                $number = 0;
                while ($row_data = mysqli_fetch_assoc($result)) {
                    $payment_id = $row_data['payment_id'];
                    $order_id = $row_data['order_id'];
                    $invoice_number = $row_data['invoice_number'];
                    $amount = $row_data['amount'];
                    $payment_mode = $row_data['method_id'];
                    $date = $row_data['date'];

                    $username = $row_data['username'];
                    $number++;

                    echo "<tr>
                            <td>$number</td>
                            <td>$invoice_number</td>
                            <td>$amount</td>
                            <td>$payment_mode</td>
                            <td>$date</td>
                            <td>$username</td>
                            <td><a href='index.php?delete_orders=<?php echo  $order_id ?>' type='button' class='' data-bs-toggle='modal' data-bs-target='#exampleModal'><i class='fa-solid fa-trash text-dark'></i></a></td>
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
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="index.php?list_payments" class="text-light text-decoration-none">No</a></button>
        <button class="btn btn-dark text-light"><a href='index.php?delete_payments=<?php echo  $payment_id ?> ' class="text-light text-decoration-none">Yes</a></button>
      </div>
    </div>
  </div>
</div>