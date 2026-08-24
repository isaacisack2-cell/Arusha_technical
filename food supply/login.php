<?php
session_start();
require_once "config.php";

$message = "";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $result = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $res = $conn->query($result);
    if($res->num_rows > 0){
        $_SESSION['user'] = $u;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "❌ Login Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    margin:0;
    background:#0f172a;
    font-family:Arial,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box{
    background:#fff;
    padding:30px;
    width:320px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.3);
}
h2{
    text-align:center;
    color:#2563eb;
}
input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:6px;
}
button{
    width:100%;
    padding:10px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover{
    background:#1d4ed8;
}
.msg{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
</style>
</head>
<body>

<div class="box">
<h2>Login</h2>

<?php if($message!=""){ ?>
<div class="msg"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

</div>

</body>
</html>