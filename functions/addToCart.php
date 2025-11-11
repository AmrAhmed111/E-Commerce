<?php
    session_start();

    require_once "../admin/functions/connect.php";

    if(isset($_GET['product_id'])) {
        $product_id = intval($_GET['product_id']);

        if(isset($_SESSION['user_login'])) {
            $user_id = intval($_SESSION['user_login']);
        } else {
            header("location: ../login.php");
            // echo "You must be logged in to add products to the cart";
            exit;
        }

        $check_Pro = "SELECT * FROM carts WHERE user_id = '$user_id' AND product_id = '$product_id'";
        $query = $conn -> query($check_Pro);

        if($query -> num_rows > 0) {
            $check_Pro = "UPDATE carts SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
        } else {
            $check_Pro = "INSERT INTO carts (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '1')";
        }

        if($conn -> query($check_Pro)) {
            header("location: ../cart.php");
            exit;
        } else {
            echo $conn -> connect_error;
        }

    } else {
        echo "No product selected";
    }