<?php
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $privileges = $_POST['privileges'];

    require_once 'connect.php';

    if(!empty($password)) {
        $pass = md5($password);
        $updatePass = "UPDATE admins SET password = '$pass' WHERE id = '$id' ";
        $conn -> query($updatePass);
    }

    $updateAdmin = "UPDATE admins SET username = '$username', address = '$address', email = '$email',
                        phone = '$phone', gender = '$gender', priv_id = '$privileges' WHERE id = '$id' ";
    $query = $conn -> query($updateAdmin);

    if($query) {
        header("location: ../admins.php");
    } else {
        echo $conn -> error;
    }