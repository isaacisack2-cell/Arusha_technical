<?php
require "connection.php";

$id = (int)$_GET['id'];
$sql_get_file = $pdo->prepare("SELECT * FROM uploads WHERE id=$id");
$sql_get_file -> execute();
$result = $sql_get_file -> fetch();
if(count($result) > 0){
    $file_path = "uploads/".pathinfo($result['name'],PATHINFO_BASENAME);
    unlink($file_path);
}



$sql = $pdo->prepare("DELETE FROM uploads WHERE id=$id");
$sql->execute();
header("location:view_uploaded_file.php");