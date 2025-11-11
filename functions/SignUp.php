<?php
    session_start();
    require_once "../admin/functions/connect.php";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);
        $phone = $_POST['phone'];
        $address = $_POST['address'];

        $inputs = ['firstName', 'lastName', 'username', 'email', 'password', 'phone', 'address'];
        $errors = [];

        foreach($inputs as $name) {
            if(empty($_POST[$name])) {
                $errors[$name] = $name . " this field is required";
            }
        }
    }

    if(empty($errors)) {
        $inser_user = "INSERT INTO users (firstname, lastname, username, password, email, phone, address)
                        VALUES ('$firstName', '$lastName', '$username', '$password', '$email', '$phone', '$address')";
        $conn -> query($inser_user);

        header("location: ../login.php");
    } else {
        $_SESSION['user_errors'] = $errors;
        header("location: ../signup.php?action=add");
        exit();
    }