<?php
try{
    $pdo = new PDO("mysql:host=localhost;dbname=hospital","isaac","isaacisack206");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    #echo "connection imekubali";
}catch(PDOException $e){
    echo "connection imefeli due to ".$e->getMessage();
}