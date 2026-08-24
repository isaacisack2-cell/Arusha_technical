<?php
if(isset($_POST['login'])){
$data = [
    "name" => $_POST['name'],
    "password" => $_POST['password'],
    "brand" => "xiaomi",
    "RAM" => 8,
    "is_android" => true,
    "apps" => ["tiktok","gemini","claude","tigopesa"]
];

$json_data = json_encode($data);

$ch = curl_init("http://127.0.0.1:5000/api/server");
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$json_data);
curl_setopt($ch,CURLOPT_HTTPHEADER,['Content-Type:application/json']);

$returned_data = curl_exec($ch);
curl_close($ch);
$returned_clean_data = json_decode($returned_data);
if($returned_clean_data->status == "failed"){
    $error = "log in failed invalid credentials";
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
        :root{
            --color: #00ff00;
            --padding: 20px;
            --border: 10px;
        }

        body{
            background-color: black;
            height: 100vh;
            color: var(--color);
            font-family: monospace;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        form{
            border:2px solid var(--color);
            padding: 30px;
            border-radius: 40px;
            height: auto;
            width: 450px;
            box-shadow: 0 0 5px var(--color);
            font-size: 25px;
            font-weight: bold;
            font-family: serif;
        }

        .input-group{
            display: flex;
            width: 100%;
            overflow: hidden;
            margin-top:30px;
            flex-direction: column;
            margin-left: 24px;
        }

        form input{
            border:1px solid var(--color);
            border-radius: var(--border);
            height: 40px;
            width: 90%;
            font-weight: bold;
            font-size: 17px;
            outline: none;
            background: #52484867;
            color: rgb(255,255,255);
            padding-left: 10px;
        }

        form input:focus,form input:hover{
            transition: all 0.6s ease-in;
            box-shadow: 10px 10px 34px var(--color);
            background: white;
            color:black;
        }

        form button{
            margin-top: 30px;
            margin-bottom: 30px;
            width: 100%;
            height: 45px;
            border:2px solid var(--color);
            border-radius: 30px;
            font-weight: bold;
            font-size: 18px;
            background: none;
            color: var(--color);
        }

        form button:hover{
            transition: all 0.5s ease-in;
            color: black;
            background-color: var(--color);
            box-shadow: 0 0 18px var(--color);
            transform: scale(1.03);
        }

        .error-box{
            color:#ff0000;
            font-weight: 500;
            font-family: Arial, Helvetica, sans-serif;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php if(isset($returned_clean_data) && $returned_clean_data->status == "success"): ?>
    <h1>
        <?= "[MESSAGE]<br>".$returned_clean_data->message ?>
    </h1>
    <?php else: ?>
    <?php if(isset($error)): ?>
        <div class="error-box"><h4><?= $error; ?></h4></div>
    <?php endif; ?>
    <form method="POST">
        <div class="input-group">
            <label for="name">NAME:</label>
            <input type="text" name="name" id="name" placeholder="enter username" required>
        </div>
        <div class="input-group">
            <label for="password">PASSWORD:</label>
            <input type="password" name="password" id="password" required placeholder="enter your password ">
        </div>
        <button type="submit" name="login">LOGIN</button>
    </form>
    <?php endif; ?>
</body>
</html>