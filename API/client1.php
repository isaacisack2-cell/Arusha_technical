<?php
if(isset($_POST['confirm'])):
    $set_pass = (string)$_POST['set_password'];
    $confirm_pass = (string)$_POST['confirm_password'];

    if($set_pass != $confirm_pass){
        $error = "password doesn't match <br>";
    }
    elseif(strlen($set_pass) < 8 || strlen($confirm_pass) < 8) {
        $error = "password most be longer than 8 chars";
    }
if(!isset($error)){
$auth = [
    "name" => $_POST['username'],
    "password" => "isaac123"
];
$json_data = json_encode($auth);


$ch = curl_init("http://127.0.0.1:5000/api/server/otp");
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$json_data);
curl_setopt($ch,CURLOPT_HTTPHEADER,['content-type:application/json','sessiontoken:123']);

$response = curl_exec($ch);
curl_close($ch);

$clean_response = json_decode($response);
$message = "status: ".$clean_response->status."<br><hr> message: ".$clean_response->message."<br><hr>";
$message_otp = ($clean_response->OTP)? $clean_response->OTP : "cant get OTP";
}
endif;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{
            --color: #00ff00;
            --radius: 30px;
            --border: 2px solid var(--color);
        }

        body{
            background-color: black;
            color: var(--color);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        form fieldset{
            border-radius: var(--radius);
            padding: 10%;
            border: var(--border);
            box-shadow: 0 0 20px var(--color);
            width: 100%;
        }

        form .input-group{
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            font-size: 25px;
            font-weight: 600;
            font-family: monospace;
            width: 100%;
        }

        .input-group input{
            height: 40px;
            font-weight: bold;
            border: var(--border);
            outline: var(--color);
            background: none;
            border-radius: 20px;
            padding-left: 20px;
            color: white;
            font-size: large;
            width: max-content;
        }

        form{
            width: 330px;
            transition: 0.6s ease-in-out;
            backface-visibility: visible;
            animation: preview 2s linear;
        }
        @keyframes previe {
            from{opacity: 0;transform: rotateX(270deg);}
            to{opacity: 1;transform: rotateX(360deg);}
        }

        form legend{
            font-size: small;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            color: #00aa00;
            letter-spacing: 0cap;
            text-shadow: 0 10px 10px var(--color);
        }

        .input-group input:hover, input:focus{
            transition: all 1s ease;
            background-color: antiquewhite;
            color: black;
            border: none;
            outline: none;
            box-shadow: 0 0 20px var(--color);
        }

        form button{
            font-family: Arial, Helvetica, sans-serif;
            margin-top: 10%;
            width: 100%;
            height: 40px;
            font-weight: bold;
            font-size: 16px;
            color: var(--color);
            border: 2px solid var(--color);
            background: none;
            border-radius: var(--radius);
            transition: all 0.5s ease;
        }

        form button:hover{
            background-color: var(--color);
            color: black;
            box-shadow: 0 0 20px var(--color);
        }

        .error-box{
            color: red;
            font-size: larger;
            font-weight: 200;
            font-family:Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif ;
            margin-top: 20px;
        }

        .message-box{
            color:#0000ff;
            font-family: monospace;
            font-size: xx-large;
            font-weight: bold;
            font-display: block;
        }
    </style>
</head>
<body>
    <?php if(isset($message)): ?>
        <div class="message-box"><?= $message."<br><hr><br>"; ?></div>
        <?php if(isset($message_otp)): ?>
            <div class="message-box-otp">your OTP: <?= "<br>".$message_otp."<br><hr>"; ?></div>
        <?php endif; ?>
    <?php else: ?>
    <form method="post">
        <fieldset><legend>CONFIRM YOUR CREDINTIALS</legend>
            <div class="input-group">
                <label for="username">USER-NAME:</label>
                <input type="text" name="username" id="username" required placeholder="enter your name.....">
            </div>

            <div class="input-group">
                <label for="set_password">SET-PASSWORD:</label>
                <input type="password" name="set_password" id="set_password" required placeholder="minimum 8 characters ">
            </div>

            <div class="input-group">
                <label for="confirm_password">CONFIRM-PASSWORD:</label>
                <input type="password" name="confirm_password" id="confirm_password" required placeholder="re-enter the password..">
            </div>
            <?php if(isset($error)): ?>
                <div class="error-box"><?= $error ?></div>
            <?php endif; ?>

            <button type="submit" name="confirm">CONFIRM</button>
        </fieldset>
    </form>
    <?php endif; ?>
</body>
</html>