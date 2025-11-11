<?php
    require_once "../connect.php";

    $id = $_POST['id'];

    $updateMes = "UPDATE message SET view = 1 WHERE id = '$id' ";
    $query = $conn -> query($updateMes);

    if($query) {
        $SelMes = "SELECT count(*) AS counter FROM message WHERE view = 0";
        $query = $conn -> query($SelMes);
        $count = $query -> fetch_assoc();
        echo $count['counter'];
        // $count = $query -> num_rows;
        // echo $count;
    }