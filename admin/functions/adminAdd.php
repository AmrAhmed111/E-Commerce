<?php
    require_once "connect.php";
    // header('Content-Type: application/json');


    if(isset($_POST['save_admin'])) {
        $username = $_POST['username'];
        // $password = md5($_POST['password']);
        $password = $_POST['password'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $gender = $_POST['gender'];
        $privileges = $_POST['privileges'];
    
        $errors = [];
    
        if(empty($username)) {
            $errors['username'] = "Username is required";
        }
        if(empty($password)) {
            $errors['password'] = "Password is required";
        }
        if(empty($address)) {
            $errors['address'] = "Address is required";
        }
        if(empty($phone)) {
            $errors['phone'] = "Phone is required";
        }
        if(empty($email)) {
            $errors['email'] = "Email is required";
        }
    
        if(empty($errors)) {
            $insertAdmin = "INSERT INTO admins (username, password, address, phone, email, gender, priv_id)
                            VALUES ('$username', md5('$password'), '$address', '$phone', '$email', '$gender', '$privileges')";
            $query = $conn->query($insertAdmin);
    
            if($query) {
                $res = [
                    'status' => 200,
                    'message' => 'Admin Created Successfully'
                ];
            } else {
                $res = [
                    'status' => 500,
                    'message' => 'Error occurred while creating the admin'
                ];
            }
        } else {
            $res = [
                'status' => 422,
                'message' => $errors
            ];
        }
        echo json_encode($res);
    }