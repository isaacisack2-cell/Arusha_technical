<?php
declare(strict_types = 1);

$dns = "mysql:host=localhost;dbname=file_upload;charset=utf8mb4";
$user = "isaac";
$password = "isaacisack206";
$pdo = null;

try{
    $pdo = new PDO($dns,$user,$password,[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
}catch(Exception $e) {
    exit("Error occured: ".$e->getMessage());
}

?>