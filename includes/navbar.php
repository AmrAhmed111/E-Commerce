<?php
    require_once "admin/functions/connect.php";

    if(isset($_SESSION['user_login'])) {
        $user_id = $_SESSION['user_login'];

        $num_pro = "SELECT COUNT(*) as total_items FROM carts WHERE user_id = '$user_id' ";
        $query = $conn -> query($num_pro);

        if($query -> num_rows > 0) {
            $row = $query -> fetch_assoc();
            $total_items = $row['total_items'];
        } else {
            $total_items = 0;
        }
    } else {
        $total_items = 0;
    }
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Boutique | Ecommerce bootstrap template</title>
<meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="all,follow">
<!-- Bootstrap CSS-->
<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
<!-- Lightbox-->
<link rel="stylesheet" href="vendor/lightbox2/css/lightbox.min.css">
<!-- Range slider-->
<link rel="stylesheet" href="vendor/nouislider/nouislider.min.css">
<!-- Bootstrap select-->
<link rel="stylesheet" href="vendor/bootstrap-select/css/bootstrap-select.min.css">
<!-- Owl Carousel-->
<link rel="stylesheet" href="vendor/owl.carousel2/assets/owl.carousel.min.css">
<link rel="stylesheet" href="vendor/owl.carousel2/assets/owl.theme.default.css">
<!-- Google fonts-->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@300;400;700&amp;display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Martel+Sans:wght@300;400;800&amp;display=swap">
<!-- theme stylesheet-->
<link rel="stylesheet" href="css/style.default.css" id="theme-stylesheet">
<!-- Custom stylesheet - for your changes-->
<link rel="stylesheet" href="css/custom.css">
<!-- Favicon-->
<link rel="shortcut icon" href="img/favicon.png">
<!-- Tweaks for older IEs--><!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
<!-- Ajax -->
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<!-- CSS => Aleritfy -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
<!-- <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.rtl.min.css"/> -->
<!-- JavaScript => Aleritfy -->
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js"></script>
<style>
    .alertify-notifier {
        color: white;
        text-align: center;
    }
    .lightStar {
        color: #d3d3d3;
    }
</style>
</head>
<body>
<div class="page-holder">
    <!-- navbar-->
    <header class="header bg-white">
    <div class="container px-0 px-lg-3">
        <nav class="navbar navbar-expand-lg navbar-light py-3 px-lg-0"><a class="navbar-brand" href="index.php"><span class="font-weight-bold text-uppercase text-dark">Boutique</span></a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <!-- Link-->
                <a class="nav-link <?= $current == 'index' ? 'active' : '' ?>" href="index.php">Home</a>
            </li>
            <li class="nav-item">
                <!-- Link-->
                <a class="nav-link <?= $current == 'shop' ? 'active' : '' ?>" href="shop.php">Shop</a>
            </li>
            <li class="nav-item">
                <!-- Link-->
                <a class="nav-link <?= $current == 'contact' ? 'active' : '' ?>" href="contact.php">Contact Us</a>
            </li>
            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" id="pagesDropdown" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pages</a>
                <div class="dropdown-menu mt-3" aria-labelledby="pagesDropdown">
                    <a class="dropdown-item border-0 transition-link" href="index.php">Homepage</a>
                    <a class="dropdown-item border-0 transition-link" href="shop.php">Category</a>
                    <a class="dropdown-item border-0 transition-link" href="cart.php">Shopping cart</a>
                    <a class="dropdown-item border-0 transition-link" href="checkout.php">Checkout</a>
                    <a class="dropdown-item border-0 transition-link" href="contact.php">Contact Us</a>
                </div>
            </li>
            </ul>
            <ul class="navbar-nav ml-auto">               
            <li class="nav-item">
                <a class="nav-link" href="cart.php">
                    <i class="fas fa-dolly-flatbed mr-1 text-gray"></i>Cart
                    <strong class="text-gray">
                        (<?= $total_items ?>)
                    </strong>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="far fa-heart mr-1"></i><small class="text-gray">(0)</small>
                </a>
            </li>
            <li class="nav-item">
                <?php
                    if(isset($_SESSION['user_login'])){
                ?>
                    <a class="nav-link" href="functions/logoutUser.php">
                        <i class="fas fa-sign-out-alt text-gray"></i> Logout
                    </a>
                <?php } else { ?>
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-user-alt mr-1 text-gray"></i> Login
                    </a>
                <?php } ?>
            </li>
            </ul>
        </div>
        </nav>
    </div>
    </header>