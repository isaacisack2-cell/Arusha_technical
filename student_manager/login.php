<?php
session_start();
if(isset($_SESSION['admin'])){
    header("location:student.php");
}

if(isset($_POST["login"])){
    try{
        require "connection.php";
        $sql = $pdo->prepare("SELECT * FROM admins WHERE name=:name");
        $sql->execute([
            ':name' => $_POST["username"]
        ]);
        $admin = $sql->fetch();
        $password = $admin["password"]==$_POST["pass"];
        if($admin && $password){
            $_SESSION["admin"] = $_POST["username"];
            header("location:student.php");
        }else{
            $message = "wrong username or password <br>";
        }
    }catch(PDOException $e){
        echo "there is an error ".$e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>log to admin panel</title>
    <style>
        body{
            height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:radial-gradient(circle at bottom left,white,black);
        }

        .message{
            color:red;
            font-size:15px;
            font-weight:bold;
        }

        form{
            border:1px solid blue;
            width:300px;
            height:250px;
            padding:30px;
            background-color:darkgreen;
            box-shadow:10px 10px 20px black;
            border-radius:20px 40px;
        }

        form input{
            width:100%;
            height:50px;
            border-radius:2px 10px;
            border:none;
            box-shadow:0 0 20px white;
            margin-bottom:20px;
            margin-top:10px;
            font-size:18px;
            transition:all 1s ease;
        }
        form input:hover,form input:focus{
            outline:none;
            background-color:blue;
        }

        button{
            width:100%;
            height:40px;
            background-color:cyan;
            color:black;
            border:none;
            transition:all 0.1s ease;
        }

        button:hover{
            transform:scale(1.1);
            box-shadow:0 0 20px cyan;
        }
    </style>
</head>
<body>
    <div>
    <h1> ADMIN LOGIN </h1>
    <form action="" method="POST">
        <input type="text" name="username" id="username" required placeholder="USER NAME ... ">
        <br><br>
        <input type="password" name="pass" id="pass" placeholder="enter your passsword ... " required>
        <br>
        <?php if(isset($message)): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?><br>
        <button type="submit" name="login">LOG IN</button>
        </form>
</div>
</body>
</html>