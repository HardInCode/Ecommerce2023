<!-- connect file -->
<?php
include('../includes/connect.php');
include('../function/common_function.php');
@session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
     <!-- font awsome link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- css -->
    <link rel="stylesheet" href="../Css/Stylee.css">
    <style>
        
.footer {
    
    position: relative; 
    bottom: 0;
    margin: 0;
    
}
.product_img {
    width: 100px;
    object-fit: contain;
}
    
    </style>
</head>
<body>
    <!-- navbar -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg navbar-light bg-dark">
            <div class="container-fluid">
                <img src="../images/Logo-removebgWhite.png" alt="Logo" class="Logo">
                <nav class="navbar navbar-expand-lg">
                    <ul class="navbar-nav">
                
                            <?php
                            
                            if (!isset($_SESSION['admin_name'])) {
                                echo  "'<li class='nav-item'>
                                <a class='nav-link' href='#'>Welcome Guest</a>
                            </li>";
                            } else {
                                echo  "'<li class='nav-item'>
                                <a class='nav-link text-light' href='#'>Welcome ". $_SESSION['admin_name']."</a>
                            </li>";
                            }
                            
                            ?>
                   
                    </ul>
                </nav>
            </div>
        </nav>

        <!-- second section -->
        <div class="bg-light">
            <h3 class="text-center p-2">Manage Details</h3>   
        </div>

        <!-- third section -->
        <div class="row d-flex">
            <div class="col-md-12 bg-secondary p-1 d-flex justify-content-center">
                <div class="button text-center">
                    <button class="my-1"><a href="insert_product.php" class="nav-link text-light bg-dark p-3">Insert Products</a></button>
                    <button><a href="index.php?view_products" class="nav-link text-light bg-dark p-3">View Products</a></button>
                    <button><a href="index.php?insert_category" class="nav-link text-light bg-dark p-3">Insert Categories</a></button>
                    <button><a href="index.php?view_categories" class="nav-link text-light bg-dark p-3">View Categories</a></button>
                    <button><a href="index.php?insert_brands" class="nav-link text-light bg-dark p-3">Insert Brands</a></button>
                    <button><a href="index.php?view_brands" class="nav-link text-light bg-dark p-3">View Brands</a></button>
                    <button><a href="index.php?insert_PayMethods" class="nav-link text-light bg-dark p-3">Insert Payment Methods</a></button>
                    <button><a href="index.php?view_pay_method" class="nav-link text-light bg-dark p-3">View Payment Methods</a></button><br>
                    <button><a href="index.php?list_orders" class="nav-link text-light bg-dark p-3">All Orders</a></button>
                    <button><a href="index.php?list_payments" class="nav-link text-light bg-dark p-3">All Payments</a></button>
                    <button><a href="index.php?list_users" class="nav-link text-light bg-dark p-3">List Users</a></button>
                    <button><a href="logout.php" class="nav-link text-light bg-dark p-3">Log Out</a></button>
                </div>
            </div>
        </div>
    </div>

    <!-- fourth section -->
    <div class="container my-3">
        <?php
        if (isset($_GET['insert_category'])) {
            include('insert_categories.php');
        }
        if (isset($_GET['insert_brands'])) {
            include('insert_brands.php');
        }
        if (isset($_GET['insert_PayMethods'])) {
            include('insert_PayMethods.php');
        }
        if (isset($_GET['view_products'])) {
            include('view_products.php');
        }
        if (isset($_GET['edit_products'])) {
            include('edit_products.php');
        }
        if (isset($_GET['delete_products'])) {
            include('delete_product.php');
        }
        if (isset($_GET['view_categories'])) {
            include('view_categories.php');
        }
        if (isset($_GET['view_brands'])) {
            include('view_brands.php');
        }
        if (isset($_GET['edit_category'])) {
            include('edit_categories.php');
        }
        if (isset($_GET['delete_category'])) {
            include('delete_categories.php');
        }
        if (isset($_GET['edit_brand'])) {
            include('edit_brands.php');
        }
        if (isset($_GET['delete_brand'])) {
            include('delete_brands.php');
        }
        if (isset($_GET['view_pay_method'])) {
            include('view_pay_method.php');
        }
        if (isset($_GET['delete_pay_method'])) {
            include('delete_pay_method.php');
        }
        if (isset($_GET['edit_pay_method'])) {
            include('edit_pay_method.php');
        }
        if (isset($_GET['list_orders'])) {
            include('list_orders.php');
        }
        if (isset($_GET['delete_orders'])) {
            include('delete_orders.php');
        }
        if (isset($_GET['list_payments'])) {
            include('list_payments.php');
        }
        if (isset($_GET['delete_payments'])) {
            include('delete_payments.php');
        }
        if (isset($_GET['list_users'])) {
            include('list_users.php');
        }
        if (isset($_GET['delete_users'])) {
            include('delete_users.php');
        }
        ?>
    </div>

</div>

<!-- Lastsection --> 
<div>
 <?php include('../includes/footer.php'); ?>
 </div>
    <!-- bootsrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>