<?php
session_start();
require "connect.php";
include "link.php";

if(isset($_POST['sign_in'])){
    $name = $_POST['name'];
    $password = password_hash($_POST['pass'],PASSWORD_DEFAULT);
    $age = $_POST['age'];

    $sql = "INSERT INTO members(name,password,age) VALUES ('$name','$password',$age)";
    if(mysqli_query($conn,$sql)){
        echo "YOUR INFORMATION ARE SAVED";
        header("location:login.php");
    }else{
        echo "FAILED TO REGISTER";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sign in form</title>
    <style>
        body{background-image:url('sun\ set\ .jpg');background-size:cover;background-repeat: no-repeat;background-position: center;color:black;font-size:17px;}
        form{width:50%;height:auto;padding:40px;border:3px solid white;background-color:none;box-shadow:0 0 30px white;border-radius:20px 40px;}
        form input{width:100%;height:40px;border-radius:14px;outline:none;box-shadow:inset 3px 6px 5px rgba(23,45,12,0.5);padding-left:12px;font-size:16px;color:blue;font-weight:bold;}
        form button{width:100%;height:40px;padding:10px;background-color:cyan;color:black;border:none;border-radius:20px;font-size: 14px;font-weight: bold;}
        form button:hover{transition: all 0.8s ease-out;box-shadow: 0 0 30px cyan;transform: scale(1.04);font-family:monospace;}
        form input:hover,form input:focus{transition:all 0.5s ease-in-out;border-radius:  0px;box-shadow: none;} 
        #container{width:100%;margin:0;display: flex;align-items: center;justify-content: center;flex-direction: column;}
    </style>
</head>
<body><div id="container">
    <h1 style="text-align:center;">SIGN IN</h1>
    <form method="post">
        <label for="name">NAME:</label><br>
        <input type="text" name="name" id="name" required placeholder="enter your name..">
        <br><br>
        <label for="pass">PASSWORD:</label><br>
        <input type="password" name="pass" id="pass" required placeholder="set your password ">
        <br><br>
        <label for="age">AGE</label><br>
        <input type="number" name="age" id="age" required value="18">
        <br><br>
        <button type="submit" name="sign_in">SIGN IN</button>
    </form>
    <h3>ALREADY REGISTERED LOG IN <a href="login.php">HERE</a></h3>
</div>
</body>
</html>