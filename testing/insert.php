<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="number" name="userid" placeholder="enter user-id"><br><br>
        <input type="text" name="username" placeholder="enter user-name"><br><br>
        <input type="email" name="useremail" placeholder="enter your email"><br><br>
        <input type="password" name="userpass" placeholder="enter your password"><br><br>
        <input type="tel" name="userphone" placeholder="enter your phone number"><br><br>
        <button type="submit" name="submit">SIGN IN</button>
    </form>

<?php
if(isset($_POST['submit'])){
    $id = $_POST['userid'];
    $name = $_POST['username'];
    $email = $_POST['useremail'];
    $pass = $_POST['userpass'];
    $phone = $_POST['userphone'];

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error = "invalid email $email";
    }

    if(!isset($error)){
        try{
            $pdo = new PDO("mysql:host=localhost;dbname=pdodb","isaac","isaacisack206");
            $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            $sql = $pdo->prepare("INSERT INTO pdotable (id,name,email,password,phoneno) VALUES (:id,:name,:email,:pass,:phone)");
            $sql->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':pass' => $pass,
                ':phone' => $phone
                ]);
                echo "<h1 style='color:green;'>TAARIFA ZA $name ZIMEHIFADHIWA SALAMA</h1><br>";
        }
        catch(PDOException $e){
            echo "<h2 style='color:red;'>TAARIFA ZA $name HAZIJAHIFADHIWA KWA SABABU YA: ".$e->getMessage();
        }}else{
            echo "<h5 style='color:red;'>".$error."</h5>";
        }
}
?>

</body>
</html>