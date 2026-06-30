<?php


    $conn = mysqli_connect('localhost','root','','eproject');

    $delID = $_GET['id'];

    $sql = "DELETE FROM theaters WHERE id = '$delID'";

    $res = mysqli_query($conn,$sql);

    if($res){
        header('Location:view_all_theaters.php');
    }

?>