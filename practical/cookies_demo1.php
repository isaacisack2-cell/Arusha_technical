<?php
if(isset($_POST['sign'])){
    setcookie("session","1234",time() + 120,"/");
    header("refresh:0");
}

$ujumbe = "";
if(isset($_COOKIE["session"])){
    $ujumbe = "WELCOME BACK";
}else{
    $ujumbe = "SIGN-IN PLEASE";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cookie testing</title>
</head>
<body>
    <h1><?php echo $ujumbe; ?></h1>
    <?php if(!isset($_COOKIE['session'])): ?>
        <form action="" method="post">
            <input type="text" name="name" placeholder="enter your name ...." required onfocus="fetch('cookies_demo1.php?name=GUNDA');">
            <br><br>
            <button type="submit" name="sign">SIGN</button>
        </form>
        <?php else: ?>
            <h1>this website open after cookie</h1>
            <?php endif; ?>
        <?= $_GET["name"] ?>
</body>
</html>