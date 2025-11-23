<h3 class="text-center text-success">All Payment Methods</h3>


<table class="table table-bordered mt-5">
    <thead class="bg-dark">
        <tr>
            <th>Slno</th>
            <th>Method Title</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody class="bg-secondary text-light">
        <?php
        
        $select_method = "SELECT * FROM `payment_method`";
        $result = mysqli_query($conn, $select_method);
        $number = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $method_id = $row['method_id'];
            $method_title = $row['method_title'];
            $number++;   
        ?>
        <tr>
            <td><?php echo $number ?></td>
            <td><?php echo $method_title ?></td>
            <td><a href='index.php?edit_pay_method=<?php echo  $method_id ?>'><i class='fa-solid fa-pen-to-square text-dark'></i></a></td>
            <td><a href='index.php?delete_pay_method=<?php echo  $method_id ?>' type="button" class="" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class='fa-solid fa-trash text-dark'></i></a></td>
        </tr>
       <?php } ?>
    </tbody>
</table>



<!-- Button trigger modal
<button type="button" class="btn btn-dark text-light" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Launch demo modal
</button> -->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
       
      <div class="modal-body">
        <h4>Delete this?</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="index.php?view_pay_method" class="text-light text-decoration-none">No</a></button>
        <button class="btn btn-dark text-light"><a href='index.php?delete_pay_method=<?php echo  $method_id ?> ' class="text-light text-decoration-none">Yes</a></button>
      </div>
    </div>
  </div>
</div>