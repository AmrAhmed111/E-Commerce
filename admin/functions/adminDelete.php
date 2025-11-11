<?php
    require_once "connect.php";
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        $del_admin = "DELETE FROM admins WHERE id = '$id'";

        if ($conn->query($del_admin)) {
            echo 'success';
        } else {
            http_response_code(500);
            echo 'failure';
        }
    } else {
        http_response_code(400);
        echo 'Invalid request';
    }