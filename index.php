<!-- connect file -->
<?php
include('includes/connect.php');
include('function/common_function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Web</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="Css/Stylee.css">
    <style>
    .navbar-toggler-icon {
        background-color: white;
        border-radius: 5px
        
    }

    .navbar-toggler {
        border-color: white;
    }

    .navbar-toggler:focus,
    .navbar-toggler:hover {
        background-color: white; 
    }
</style>

</head>
<body>
    <!-- Navbar -->
    <div class="container-fluid p-0">
        <!-- First Navbar -->
        <nav class="navbar navbar-expand-lg bg-dark ">
            <div class="container-fluid">
                <img src="images/Logo-removebgWhite.png" alt="Logo" class="Logo">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item ">
                            <a class="nav-link active text-light" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="display_all.php">Products</a>
                        </li>
                        <?php
                        
                        if (isset($_SESSION['username'])) {
                            echo " <li class='nav-item'>
                            <a class='nav-link text-light' href='users_area/profile.php'>My Account</a>
                        </li>";
                        } else {
                            echo " <li class='nav-item'>
                            <a class='nav-link text-light' href='users_area/users_registration.php'>Register</a>
                        </li>";
                        }
                        
                        ?>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><sup> <?php cartItem(); ?></sup></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">Total Price: <?php totalCartPrice(); ?> /-</a>
                        </li>
                    </ul>

                    <form class="d-flex" action="search_product.php" method="get">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                        <!-- <button class="btn btn-outline-light" type="submit">Search</button> -->
                        <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                    </form>
                </div>
            </div>
        </nav>

        <!-- cart funtion -->
        <?php
        cart();
        ?>
        <!-- Second Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <?php
                
                if (!isset($_SESSION['username'])) {
                    echo  "'<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome Guest</a>
                </li>";
                } else {
                    echo  "'<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome ". $_SESSION['username']."</a>
                </li>";
                }

                if (!isset($_SESSION['username'])) {
                    echo  "<li class='nav-item'>
                    <a class='nav-link' href='users_area/users_login.php'>Login</a>
                </li>";
                } else {
                    echo  "<li class='nav-item'>
                    <a class='nav-link' href='users_area/logout.php'>Logout</a>
                </li>";
                }
                
                ?>
            </ul>
        </nav>

        <!-- Third Section -->
        <div class="bg-light">
            <h3 class="text-center">Hard-in Store</h3>
            <p class="text-center">Communication is the heart of e-commerce and community</p>
        </div>

        <!-- Fourth Section -->
        <div class="row px-3">
            <div class="col-md-10">
                <!-- Products -->
                <div class="row">
                    <!-- Fetching products (Calling Function)-->
                    <?php
                    getProducts();
                    getUniqueCategory();
                    getUniqueBrand();
                    // $ip = getIPAddress();  
                    // echo 'User Real IP Address - '.$ip;  
                    ?>
                    <!-- <div class="col-md-4 mb-2">
                        <div class="card">
                            <img src="images/watch1.jpg" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Card title</h5>
                                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                <a href="#" class="btn btn-info">Add to cart</a>
                                <a href="#" class="btn btn-secondary">View more</a>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>

            <div class="col-md-2 bg-secondary p-0">
                <!-- Side Nav Brands -->
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-dark">
                        <a href="#" class="nav-link text-light"><h4>Delivery Brands</h4></a>
                    </li>
                    <!-- Calling function for Side Nav Brands menu -->
                    <?php
                    getBrands();
                    ?>
                </ul>

                <!-- Side Nav Categories -->
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-dark">
                        <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
                    </li>
                    <!-- Calling function for Side Nav Categories menu -->
                    <?php
                    getCategories();
                    ?>
                </ul>
            </div>
        </div>

        <!-- Last Section --> 
        <!-- include footer -->
        <?php include('includes/footer.php'); ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
