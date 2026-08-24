<?php
session_start();
$connection=new mysqli("localhost","isaac","isaacisack206","sham");
if(!$connection){
    die("connection failed");
}
if(isset($_COOKIE["username"])){
    header("location:users.php");
}

if(isset($_SESSION["username"])){
    header("location:users.php");
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE name='$username'";
    $sql_query = $connection->query($sql);
    if(mysqli_num_rows($sql_query)){
        $row = mysqli_fetch_assoc($sql_query);
        if(password_verify($password,$row['password'])){
            #setcookie("username","jina langu",time()+60,"/");
            $_SESSION["username"] = "jina langu";
            header("location:users.php");
        }else{
            echo "wrong password";
        }
    }else{
        echo "your not a member";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
    username <br>
    <input type="text" name="username" required>
    <br><br>
    password: <br>
    <input type="password" name="password" required>
    <br><br>
    <button type="submit" name="login">LOG IN</button>
    </form>
    <p>dont have an account click <a href="reg.php">here</a> to register</p>
</body>
</html>