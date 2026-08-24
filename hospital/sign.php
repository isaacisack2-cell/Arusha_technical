<?php
require 'connection.php';
try{
$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['tel'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$date = $_POST['date'];
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$sql = $pdo->prepare("INSERT INTO patient(bima,name,email,phone,gender,age) VALUES (:id,:name,:email,:phone,:gender,:age)");
$sql->execute([
    ':id' => $id,
    ':name' => $name,
    ':email' => $email,
    ':phone' => $phone,
    ':gender' => $gender,
    ':age' => $age
]);

echo "<h1 style='color:green'>taarifa za $name zimehifadhiwa salama</h1><br>";
}catch(PDOException $e){
    echo "<h1 style='color:red;'>sorry there was a problem: ".$e->getMessage()."</h1>";
}