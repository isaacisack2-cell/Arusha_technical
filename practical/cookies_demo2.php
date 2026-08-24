<?php 
if(isset($_POST["btn"])){
    setcookie("session","123",time() + 30,"/");
    header("refresh:0");
}

$ujumbe = "";
if(isset($_COOKIE["session"])){
    $ujumbe = "your session id is {$_COOKIE['session']} <br>";
}else{
    $ujumbe = "LOOKS LIKE YOUR NEW IN THIS PAGE ACCEPT COOKIES FIRST TO CONTINUE <br>";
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
    <h1><?php echo $ujumbe; ?></h1>
    <button type="button" name="btn">accept cookies</button>
</body>
</html>