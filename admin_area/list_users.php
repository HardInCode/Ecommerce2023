<h3 class="text-center text-success">All Users</h3>
<table class="table table-bordered mt-5 text-center">
    <thead class="bg-dark text-light">
        <?php 
        
        $get_users = "SELECT * FROM `users`";
        $result = mysqli_query($conn, $get_users);
        $row_count = mysqli_num_rows($result);
        

            if ($row_count == 0) {
                echo "<h2 class='text-danger text-center mt-5'>No users registered</h2>";
            } else {
              echo " <tr>
                    <th>Sl no</th>
                    <th>Username</th>
                    <th>User email</th>
                    <th>User image</th>
                    <th>User Address</th>
                    <th>User Mobile</th>
                    <th>Delete</th>
                </tr>
            </thead> 
            <tbody class='bg-secondary text-light'>";
            

                $number = 0;
                while ($row_data = mysqli_fetch_assoc($result)) {
                    $user_id = $row_data['user_id'];
                    $username = $row_data['username'];
                    $user_email = $row_data['user_email'];
                    $user_image = $row_data['user_image'];
                    $user_address = $row_data['user_address'];
                    $user_mobile = $row_data['user_mobile'];
                    $number++;

                    echo "<tr>
                            <td>$number</td>
                            <td>$username</td>
                            <td>$user_email</td>
                            <td><img src='../users_area/users_image/$user_image' alt='$username' class = 'product_img'></td>
                            <td>$user_address</td>
                            <td>$user_mobile</td>
                            <td><a href='index.php?delete_users=<?php echo  $user_id ?>' type='button' class='' data-bs-toggle='modal' data-bs-target='#exampleModal'><i class='fa-solid fa-trash text-dark'></i></a></td>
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
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="index.php?list_users" class="text-light text-decoration-none">No</a></button>
        <button class="btn btn-dark text-light"><a href='index.php?delete_users=<?php echo  $user_id ?> ' class="text-light text-decoration-none">Yes</a></button>
      </div>
    </div>
  </div>
</div>