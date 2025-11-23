<h3 class="text-center text-success">All categories</h3>


<table class="table table-bordered mt-5">
    <thead class="bg-dark">
        <tr>
            <th>Slno</th>
            <th>Category Title</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody class="bg-secondary text-light">
        <?php
        
        $select_cat = "SELECT * FROM `categories`";
        $result = mysqli_query($conn, $select_cat);
        $number = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $category_id = $row['category_id'];
            $category_title = $row['category_title'];
            $number++;   
        ?>
        <tr>
            <td><?php echo $number ?></td>
            <td><?php echo $category_title ?></td>
            <td><a href='index.php?edit_category=<?php echo  $category_id ?>'><i class='fa-solid fa-pen-to-square text-dark'></i></a></td>
            <td><a href='index.php?delete_category=<?php echo  $category_id ?>' type="button" class="" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class='fa-solid fa-trash text-dark'></i></a></td>
        </tr>
       <?php } ?>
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
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="index.php?view_categories" class="text-light text-decoration-none">No</a></button>
        <button class="btn btn-dark text-light"><a href='index.php?delete_category=<?php echo  $category_id ?> ' class="text-light text-decoration-none">Yes</a></button>
      </div>
    </div>
  </div>
</div>