<?php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    require_once "../admin/functions/connect.php";

    $insertMes = "INSERT INTO message (name, phone, email, message)
                    VALUES ('$name', '$phone', '$email', '$message')";

    $query = $conn -> query($insertMes);

    if($query) {
        echo '<div class="alert alert-success my-3">Message Sent Successfully</div>';
    } else {
        echo $conn -> error;
    }