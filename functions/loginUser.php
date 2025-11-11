<?php
    session_start();
    require_once "../admin/functions/connect.php";

    if($_SERVER['REQUEST_METHOD'] == "POST") {
        $username = $_POST['username'];
        $password = md5($_POST['password']);

        $inputsLogin = ['username', 'password'];
        $login_error = [];

        foreach($inputsLogin as $inputName) {
            if(empty($_POST[$inputName])) {
                $login_error[$inputName] = $inputName . " this field is required";
            }
        }

        if (empty($login_error)) {
            $selLogin = "SELECT * FROM users WHERE username = '$username'";
            $query = $conn->query($selLogin);

            if ($query->num_rows > 0) {
                $user = $query->fetch_assoc();
                $id = $user['id'];

                if ($user['password'] === $password) {
                    $_SESSION['user_login'] = $id;
                    header("location: ../index.php");
                    exit();
                } else {
                    // Incorrect password
                    $login_error['password'] = "Password is incorrect";
                }
            } else {
                // Username not found
                $login_error['username'] = "Username does not exist";
            }
        }

        // Store the errors in the session
        $_SESSION['userLogin_error'] = $login_error;
        header("location: ../login.php?action=add");
        exit(); 
    }

    // if(empty($login_error)){
    //     $selLogin = "SELECT * FROM users WHERE username = '$username' AND password = '$password' ";
    //     $query = $conn -> query($selLogin);
    
    //     $user = $query -> fetch_assoc();
    //     $id = $user['id'];
    
    //     if($query -> num_rows > 0) {
    //         $_SESSION['user_login'] = $id;
    //         header("location: ../index.php");
    //     } else {
    //         header("location: ../login.php");
    //     }
    // } else {
    //     $_SESSION['userLogin_error'] = $login_error;
    //     header("location: ../login.php?action=add");
    //     exit();
    // }