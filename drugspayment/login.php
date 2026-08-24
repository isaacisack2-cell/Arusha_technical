<?php
session_start();
require "connect.php";
include "link.php";

if(isset($_COOKIE['username']) || isset($_SESSION["user"])){
    header("location:drugs.php");
}

if(isset($_POST['log_in'])){
    $name = $_POST['name'];
    $password = $_POST['pass'];

    $sql = "SELECT * FROM members WHERE name='$name'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password,$row['password'])){
            setcookie("username",$name,time() + 3600,"/");
            if($name=="shamsa"){
                setcookie("role","admin",time() + 3600,"/");
            }else{
                setcookie("role","user",time() + 3600,"/");
            }
            $_SESSION["user"]=$name;
            header("location:drugs.php");
        }else{
            $message = "wrong password";
        }
    }else{
        $message = "your not a member";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>log in</title>
        <style>
        body{background-color:black;color:white;font-size:17px;height:100vh;display: flex;align-items: center;justify-content: center;flex-direction: column;}
        form{width:50%;height:auto;padding:40px;border:3px solid white;background-color:darkblue;box-shadow:0 0 10px white;border-radius:20px 40px;}
        form input{width:100%;height:40px;border-radius:14px;outline:none;box-shadow:inset 5px 6px 30px black;padding:2px;font-size:25px;color:blue;text-align:20px;font-weight:bold;}
        form button{width:100%;height:45px;padding:10px;background-color:cyan;color:black;border:none;border-radius:10px;transition:all 0.4s ease;font-weight:900;font-size:20px;}
        form button:hover{box-shadow:0 0 20px cyan;transform:scale(1.05);}
        h1{color: blue;}
    </style>
</head>
<body>
    <h1>LOG IN TO PAY FOR DRUG</h1>
    <form method="post">
        <label for="name">NAME:</label><br>
        <input type="text" name="name" id="name" required placeholder="enter your name..">
        <br><br>
        <label for="pass">PASSWORD:</label><br>
        <input type="password" name="pass" id="pass" required placeholder="set your password ">
        <br><br>
        <button type="submit" name="log_in">LOG IN</button>
    </form>
    <?php if(isset($message)): ?>
        <h4 style="color:red;font-weight:500"><?= $message ?></h4>
    <?php else: ?>
    <h3>DONT HAVE AN ACCOUNT SIGN IN <a href='sign_in.php'>HERE</a></h3>
    <?php endif; ?>

</body>
</html>