<?php
if(isset($_GET["submit"])){
    $name = $_GET['name'];
    $password = $_GET['password'];
    $search = $_GET['search'];

    setcookie("username",$name,time() + 3600,"/");
    setcookie("password",$password,time() + 3600,"/");
    echo "hello ".$name." we are searching for: ".$search." wait a minute";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myprofile</title>
</head>
<body>
    <form action="" method="GET">
        <input type="text" name="name" id="name" placeholder="enter your name .... " autocapitalize="true" autofocus>
        <br><br>
        <input type="password" name="password" id="password" placeholder="set your password ... " required>
        <br><br>
        <input type="text" name="search" id="search" placeholder="search here ... " required>
        <br><br>
        <button type="submit" name="submit">SEARCH</button>
    </form>
</body>
</html>