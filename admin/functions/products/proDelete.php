<?php
    // $id = $_GET['id'];

    // require_once "../connect.php";

    // // Delete associated images first
    // $Delete_ImageSelected = "DELETE FROM image_product WHERE product_id = '$id' ";

    // if($conn -> query($Delete_ImageSelected)) {
    //     // Now delete the products
    //     $Delete_Selected = "DELETE FROM products WHERE id = '$id' ";

    //     if($conn -> query($Delete_Selected)) {
    //         header("location: ../../products.php");
    //         exit();
    //     } else {
    //         echo "Error deleting products: " . $conn -> error;
    //     }
    // } else {
    //     echo "Error deleting images: " . $conn -> error;
    // }


    require_once "../connect.php";

    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        $Delete_ImageSelected = "DELETE FROM image_product WHERE product_id = '$id' ";

        if($conn -> query($Delete_ImageSelected)) {
            $Delete_Selected = "DELETE FROM products WHERE id = '$id' ";

            if ($conn -> query($Delete_Selected)) {
                echo 'success';
            } else {
                http_response_code(500);
                echo 'failure';
            }
        } else {
            echo "Error deleting images: " . $conn -> error;
        }
    }