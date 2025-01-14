<?php
session_start();
if (!empty($_SESSION['cart'])) {
    $printCount = count($_SESSION['cart']);
} else {
    $printCount = 0;
}
if (!empty($_SESSION['user_users_id']) && !empty($_SESSION['user_users_username'])) {
    $printUsername = $_SESSION['user_users_username'];
} else {
    $printUsername = "None"; 
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>OCS - Shop</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userpage.css">
    <link rel="stylesheet" href="fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.theme.default.min.css">
    <style>
        .card {
            height: 400px; /* Set the desired height for the entire card */
        }

        .card-body {
            height: 100%; /* Occupy full height of the card */
            display: flex;
            width: 100%;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-img {
            height: 300px; /* Occupy full height of the card-body */
            object-fit: cover;
        }

        .product-img img {
            height: 300px;
            width: 100%;
        }

        .nav {
            background: url('uploads/nav.jpeg');
            background-size: cover;
            background-repeat: no-repeat;
        }

        .cardp {
            box-shadow: 3px 2px 2px 1px dodgerblue;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: url('uploads/back1.jpg');
            background-size: cover;
            background-repeat: no-repeat;
        }

        .details {
            color: red;
        }

        .details:hover {
            color: red;
        }

        .breadcrumb li {
            font-size: 20px;
        }

        .acc {
            background: url('uploads/back.jpeg');
            color: black;
        }

        .acc:hover {
            color: black;
        }

    </style>
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="#"><img src="/cakemaster/uploads/logo.png" style="width:50%;">
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span><i class="fas fa-bars mx-3
"></i></span>
                </button>
                <div class="collapse navbar-collapse nav " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link active" href="#" id="navbarDropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Shop</a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink1">
                                <?php
                                require_once('config.php');
                                $select = "SELECT * FROM cake_shop_category";
                                $query = mysqli_query($conn, $select);
                                while ($res = mysqli_fetch_assoc($query)) {
                                ?>
                                    <a class="dropdown-item" href="shop.php?category=<?php echo $res['category_id'];?>">
                                        <?php echo $res['category_name'];?>
                                    </a>
                                <?php
                                }
                                ?>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i> <span class="badge badge-pill badge-secondary"><?php echo $printCount;?></span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="uploads/default-image.jpg" alt="" class="user-avatar-md rounded-circle"></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info acc">
                                    <h5 class="mb-0 text-white nav-user-name accname"><?php echo $printUsername;?></h5>
                                    <span class="status"></span><span class="ml-2">Available</span>
                                </div>
                                <a class="dropdown-item" href="account_users.php"><i class="fas fa-user mr-2"></i>Account</a>
                                <a class="dropdown-item" href="login_users.php"><i class="fas fa-sign-in-alt mr-2"></i>Login</a>
                                <a class="dropdown-item" href="logout_users.php"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <!-- <div class="dashboard-wrapper"> -->
        <div class="container-fluid dashboard-content">

            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="page-header">
                        <h2 class="pageheader-title" style="color:#4D076C;">Products</h2>
                        <p class="pageheader-text">Proin placerat ante duiullam scelerisque a velit ac porta, fusce sit amet vestibulum mi. Morbi lobortis pulvinar quam.</p>
                        <div class="page-breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page" style="color:black;">Our products</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mx-5">

                <?php
                require_once('config.php');
                $select = "SELECT * FROM cake_shop_product where product_category = ".$_GET['category'];
                $query = mysqli_query($conn, $select);
                while ($res = mysqli_fetch_assoc($query)) {
                ?>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <div class="product-thumbnail rounded cardp">
                            <div class="product-img-head">
                                <div class="product-img">
                                    <?php
                                    $file_array = explode(', ', $res['product_image']);
                                    ?>
                                    <img src="uploads/<?php echo $file_array[0];?>" class="img-fluid">
                                </div>
                            </div>
                            <div class="product-content">
                                <div class="product-content-head">
                                    <h3 class="product-title"><?php echo $res['product_name'];?></h3>
                                    <div class="product-price">Rs. <?php echo $res['product_price'];?></div>
                                </div>
                                <div class="product_btn">
                                    <button onclick="add_cart(<?php echo $res['product_id'];?>)" class="btn btn-success">Add to Cart</button>
                                    <!-- <a href="#" onclick="add_cart(<?php echo $res['product_id'];?>)" class="btn btn-primary">Add to Cart</a> -->
                                    <a href="single_product.php?product_id=<?php echo $res['product_id'];?>" class="btn btn-outline-light details">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>

            <div class="row m-5">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                    <h1 style="color:#4D076C;">Our Categories</h1>
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="owl-carousel owl-theme">
                        <?php
                        require_once('config.php');
                        $select = "SELECT * FROM cake_shop_category";
                        $query = mysqli_query($conn, $select);
                        while ($res = mysqli_fetch_assoc($query)) {
                        ?>
                            <div class="item">
                                <div class="card h-250">
                                    <div class="card-body">
                                        <h3 class="card-title"><?php echo $res['category_name'];?></h3>
                                        <a href="shop.php?category=<?php echo $res['category_id'];?>"><img class="card-img" src="uploads/<?php echo $res['category_image'];?>"></a>
                                    </div>

                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        <div class="footer nav">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12" style="color:white">
                        Copyright © 2024 Concept. All rights reserved.
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="text-md-right footer-links d-none d-sm-block">
                            <a href="javascript: void(0);" style="color:white">About</a>
                            <a href="javascript: void(0);" style="color:white">Support</a>
                            <a href="javascript: void(0);" style="color:white">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- end footer -->
        <!-- ============================================================== -->
        <!-- </div> -->
    </div>
    <!-- ============================================================== -->
    <!-- end main wrapper -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <script>
    $(document).ready(function() {
        // Attach click event listener to the "Add to Cart" button
        $('.btn.btn-success').click(function() {
            // Check if the username is set to "None"
            if ("<?php echo $printUsername; ?>" === "None") {
                // If username is "None", display an alert box
                alert("Please login to add items to your cart.");
                // Redirect to the login page
                window.location.href = "login_users.php";
            }
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/main-js.js"></script>
    <script type="text/javascript" src="js/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                dots: 0,
                autoplay: 4000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 4
                    }
                }
            })
        });

        function add_cart(product_id) {
        // Check if the user is logged in
        if ("<?php echo $printUsername; ?>" === "None") {
            // If not logged in, display an alert
            alert("Please login to add items to your cart.");
            // Redirect to the login page
            window.location.href = "login_users.php";
        } else {
            // If logged in, proceed with adding the item to the cart
            $.ajax({
                url: 'fetch_cart.php',
                data: 'id=' + product_id,
                method: 'get',
                dataType: 'json',
                success: function(cart) {
                    console.log(cart);
                    $('.badge').html(cart.length);
                }
            });
        }
    }

    </script>

    <script>
        // Wrap the carousel initialization in a function
        function initCarousel() {
            $('.owl-carousel').owlCarousel({
                // Add your carousel options here
                // For example:
                items: 3,
                loop: true,
                margin: 10,
                nav: true,
                autoplay: false, // Turn off autoplay initially
                autoplayTimeout: 4000, // Set autoplay timeout to 1 second
            });
        }

        // Call the carousel initialization function
        $(document).ready(function() {
            initCarousel();

            // Set interval to trigger the next slide every second
            setInterval(function() {
                $('.owl-carousel').trigger('next.owl.carousel');
            }, 2000);
        });

    </script>


</body>

</html>
