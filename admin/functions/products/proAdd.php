<?php
    session_start();
    require_once "../connect.php";

    // Initialize an empty array to store errors
    $errors = array();

    // Check the form was submitted
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get form data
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

        // Image
        $images = $_FILES['image']['name'];
        $temps = $_FILES['image']['tmp_name'];

        if(empty($images[0])) {
            $errors['image'] = "At least one image is required";
        } else {
            // Determine the extensions of files that should be uploaded
            $extensions = ['jpg', 'jpeg', 'gif', 'png'];

            // Loop through the uploaded images
            foreach($images as $key => $image) {
                $imageName = $image;
                $temp = $temps[$key];
                
                // $newArr = explode('.', $imageName);
                // print_r(array_pop($newArr));
                $ext = pathinfo($imageName, PATHINFO_EXTENSION);
    
                // Check if this extension is present in the extensions array
                if(in_array($ext, $extensions)) {
                    // Check image size
                    if($_FILES['image']['size'][$key] < 2000000) {
                        $newName = md5(uniqid()) . "." . $ext;
                        move_uploaded_file($temp, "../../img-pro/" . $newName);
    
                        // Append the image name to the $imagesNames string
                        $imagesNames[] = $newName;
                    } else {
                        // Add the specific error message for the file that is too big
                        $errors['image'] .= "File size of '" . $imageName . "' is too big. It must be less than 2MB. ";
                    }
                } else {
                    // Add the specific error message for the file with an invalid extension
                    $errors['image'] .= "Extension of '" . $imageName . "' doesn't allowed. ";
                }
            }
        }
    }  

    // Insert data into the database
    if(empty($errors)) {
        $insert_pro = "INSERT INTO products (name, description, price, sale, cat_id)
                        VALUES('$name', '$description', '$price', '$sale', '$category') ";
        $query = $conn -> query($insert_pro);

        // After the product is inserted into the `products` table
        $product_id = $conn -> insert_id;

        foreach($imagesNames as $img) {
            $insert_imgPro = "INSERT INTO image_product (img_name, product_id) VALUES ('$img', '$product_id')";
            $query_imgPro = $conn -> query($insert_imgPro);
        }
        header("location: ../../products.php");
    }else {
        $_SESSION['errors'] = $errors;
        header("location: ../../products.php?action=add");
        exit();
    }