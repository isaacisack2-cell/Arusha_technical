<?php
$conn = new mysqli("localhost","isaac","isaacisack206","school");
if(!$conn){
    die("connection imefeli mzee".$conn->connect_err());
}

$sql = "INSERT INTO shule VALUE ('{$_POST['jina']}','{$_POST['alama']}')";

$result = mysqli_query($conn,$sql);
if($result){
    echo "data zimehifadhiwa salama";
}else{
    echo "kuna hitilafu";
}