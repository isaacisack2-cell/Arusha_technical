<?php
try{
    $pdo = new PDO("mysql:host=localhost;dbname=file_upload;charset=utf8mb4","isaac","isaacisack206");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

}catch(PDOException $e){
    echo "connection failed <br> [ERROR]".$e->getMessage();
}