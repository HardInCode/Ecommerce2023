<!-- connect file -->
<?php
include('../includes/connect.php');
include('../function/common_function.php');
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
     <link rel="stylesheet" href="../Css/Stylee.css">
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
                <img src="../images/Logo-removebgWhite.png" alt="Logo" class="Logo">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item ">
                            <a class="nav-link active text-light" aria-current="page" href="../index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="../display_all.php">Products</a>
                        </li>
                        <?php
                        
                        if (isset($_SESSION['username'])) {
                            echo " <li class='nav-item'>
                            <a class='nav-link text-light' href='profile.php'>My Account</a>
                        </li>";
                        } else {
                            echo " <li class='nav-item'>
                            <a class='nav-link text-light' href='users_registration.php'>Register</a>
                        </li>";
                        }
                        
                        ?>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="../cart.php"><i class="fa-solid fa-cart-shopping"></i><sup> <?php cartItem(); ?></sup></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#">Total Price: <?php totalCartPrice(); ?> /-</a>
                        </li>
                    </ul>

                   
                </div>
            </div>
        </nav>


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
                    <a class='nav-link' href='users_login.php'>Login</a>
                </li>";
                } else {
                    echo  "<li class='nav-item'>
                    <a class='nav-link' href='logout.php'>Logout</a>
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


        <!-- fourth section -->
        <div class="row ">
            <div class="col-md-2 rounded">
                <ul class="navbar-nav bg-secondary text-center mx-2 my-2" style="height:100vh">
                <li class="nav-item bg-dark ">
                            <a class="nav-link active text-light" aria-current="page" href="#"><h4>Your Profile</h4></a>
                        </li>
                        <?php
                        
                        if ($username = @$_SESSION['username']) {
                            $user_image = "SELECT * FROM `users` WHERE username = '$username'";
                            $result_image = mysqli_query($conn, $user_image);
                            $row_image = mysqli_fetch_array($result_image);
                            $user_image = $row_image['user_image'];
                            echo "<li class='nav-item bg-secondary'>
                            <img src='users_image/$user_image' alt='' class='my-4' style='width:70%;border-radius: 10%;margin: auto;margin-top: 4px;display: block;object-fit: contain;'>
                        </li>";
                        } else {
                            echo"<h1 class = 'text-danger'>No user Logged in</h1>"; 
                            echo"<h1>please Login</h1>"; 
                        }
                      
                       
                        ?>
                        
                        <li class="nav-item bg-secondary">
                            <a class="nav-link active text-light" aria-current="page" href="profile.php">Pending Orders</a>
                        </li>
                        <li class="nav-item bg-secondary">
                            <a class="nav-link active text-light" aria-current="page" href="profile.php?my_orders">My Orders</a>
                        </li>
                        <li class="nav-item bg-secondary">
                            <a class="nav-link active text-light" aria-current="page" href="profile.php?edit_account">Edit Account</a>
                        </li>
                        <li class="nav-item bg-secondary">
                            <a class="nav-link active text-light" aria-current="page" href="profile.php?delete_account">Delete Account</a>
                        </li>
                        <li class="nav-item bg-secondary">
                            <a class="nav-link active text-light" aria-current="page" href="logout.php">Log Out</a>
                        </li>
                </ul>
            </div>
            <div class="col-md-10 text-center">
                        <?php
                        
                        get_user_order_details();
                        if (isset($_GET['edit_account'])) {
                           include('edit_account.php');
                        }
                        if (isset($_GET['my_orders'])) {
                           include('user_orders_profile.php');
                        }
                        if (isset($_GET['delete_account'])) {
                           include('delete_account.php');
                        }
                        
                        ?>
            </div>
        </div>
       
        <!-- Last Section --> 
        <!-- include footer -->
        <?php include('../includes/footer.php'); ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
