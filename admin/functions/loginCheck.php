<?php
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    require_once 'connect.php';
    $selectLogin = "SELECT * FROM admins WHERE username = '$username' AND password = '$password' ";
    $query = $conn -> query($selectLogin);

    $admin = $query -> fetch_assoc();
    $id = $admin['id'];
    $priv_id = $admin['priv_id'];

    if($query -> num_rows > 0) {
        session_start();
        $_SESSION['login_id'] = $id;
        // Save the user's privilege ID in the session
        $_SESSION['privileges'] = $priv_id;
        header("location: ../index.php");
    } else {
        header("location: ../login.php");
    }