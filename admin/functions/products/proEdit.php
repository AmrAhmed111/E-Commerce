<?php
    session_start();
    require_once "../connect.php";

    // Initialize an empty array to store errors
    $errors = array();

    // Check the form was submitted
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $sale = $_POST['sale'];
        $category = $_POST['category'];

        // validate name
        if(empty($name)) {
            $errors['name'] = "Name is required";
        }
        
        // validate description
        if(empty($description)) {
            $errors['description'] = "Description is required";
        }

        // validate price
        if(empty($price)) {
            $errors['price'] = "Price is required";
        } elseif(!is_numeric($price)) {
            $errors['price'] = "Price must be a number";
        }

        // validate sale
        if(empty($sale)) {
            $errors['sale'] = "Sale is required";
        } elseif(!is_numeric($sale)) {
            $errors['sale'] = "Sale must be a number";
        }

        // validate category
        if(empty($category)) {
            $errors['category'] = "Category is required";
        }        

        // Check if an image has already been uploaded
        if ($_FILES['image']['error'][0] == 0) {
            // Delete existing images
            $delete_images = "DELETE FROM image_product WHERE product_id = '$id'";
            $conn->query($delete_images);
    
            // Update Images
            $image_Name = $_FILES['image']['name'];
            $Temp = $_FILES['image']['tmp_name'];
            $image_errors = array();
            $Extensions = ['jpg', 'jpeg', 'gif', 'png'];
    
            foreach ($image_Name as $key => $image) {
                $images_Names = $image;
                $temps = $Temp[$key];
                $Ext = pathinfo($images_Names, PATHINFO_EXTENSION);
    
                if (in_array($Ext, $Extensions)) {
                    if ($_FILES['image']['size'][$key] < 2000000) {
                        $new_Name = md5(uniqid()) . "." . $Ext;
                        move_uploaded_file($temps, "../../img-pro/" . $new_Name);
    
                        $insert_imgPro = "INSERT INTO image_product (img_name, product_id) VALUES ('$new_Name', '$id')";
                        $conn->query($insert_imgPro);
                    } else {
                        $errors['image'] .= "File size of '" . $images_Names . "' is too big. It must be less than 2MB. ";
                    }
                } else {
                    $errors['image'] .= "Extension of '" . $images_Names . "' doesn't allowed. ";
                }
            }
        }
}
    
    // Update data into the database
    if(empty($errors)) {
        $update_pro = "UPDATE products SET name = '$name', description = '$description', price = '$price', sale = '$sale',
                        cat_id = '$category' WHERE id = '$id' ";
        $query = $conn -> query($update_pro);

        header("location: ../../products.php");
    } else {
        $_SESSION['errors'] = $errors;
        header("location: ../../products.php?action=add");
        exit();
    }