<?php
    require_once "../connect.php";

    if(isset($_POST['deleteMultiple']) && isset($_POST['selectedproducts']) && isset($_POST['deleteMultiple'])) {
        $selectedproducts = $_POST['selectedproducts'];
        $ids = implode(',' , $selectedproducts);
        
        // Delete associated images first
        $DeleteImageSelected = "DELETE FROM image_product WHERE product_id IN ($ids) ";

        if($conn -> query($DeleteImageSelected)) {
            // Now delete the products
            $DeleteSelected = "DELETE FROM products WHERE id IN ($ids) ";

            if($conn -> query($DeleteSelected)) {
                header("location: ../../products.php");
                exit();
            } else {
                echo "Error deleting products: " . $conn -> error;
            }
        } else {
            echo "Error deleting images: " . $conn -> error;
        }
    } else {
        header("location: ../../products.php");
        exit();
    }