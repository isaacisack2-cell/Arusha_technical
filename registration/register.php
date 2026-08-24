<?php
try{
    $pdo = new PDO("mysql:host=localhost;dbname=","isaac","isaacisack206");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $sql = $pdo->prepare("INSERT INTO ")

}catch(PDOException $e){
    $message = "error occured ".$e->getMessage();
}