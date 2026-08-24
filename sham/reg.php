<?php
$connection=new mysqli("localhost","isaac","isaacisack206","sham");
if(!$connection){
    die("connection failed");
}

if($_SERVER["REQUEST_METHOD"]=="POST" || isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);

    $sql="INSERT INTO USERS(name,email,password) VALUES('$name','$email','$password')";
    $sqlquery=$connection->query($sql);
    if($sqlquery){
        echo "data stored";
    }
    else{
        echo "failed";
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
    <form method="POST">
        names <br><input type="text" name="name" required> <br>
        email<br>
        <input type="email"  name="email" required>
        <br> password<br><input type="password" name="password" id="">
        <br><br> <button type="submit" name="submit"> jisajili</button>
    </form>
    <p>already have an account click <a href="login.php">here</a> to log in</p>
</body>
</html>