<?php

require "vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
$dotenv->required(['APP_PASSWORD', 'SENDER_EMAIL']);

$mailer = new PHPMailer(true);
if(isset($_POST['sendBtn'])){
    $address = htmlspecialchars($_POST['clientEmail']);

    try{
        $mailer->isSMTP();
        $mailer->Host        =   "smtp.gmail.com";
        $mailer->SMTPAuth    =   true;
        $mailer->Username    =   $_ENV['SENDER_EMAIL'];
        $mailer->Password    =   $_ENV['APP_PASSWORD'];
        $mailer->SecureSMTP  =   PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port        =   587;

        $mailer->setFrom($_ENV['SENDER_EMAIL'],"ISAAC TECH LABS");
        $mailer->addAddress($address);

        $mailer->isHTML(true);
        $mailer->Subject     =   "Welcome ISAAC TECH LABS digital Solutions";
        $mailer->Body      =   "<h1>HELLO FROM <b>ISAAC LABS</b></h1><kbd>Your welcome</kbd><hr><p>We saw your contact from our website so much welcome for services</p><button>Select Service</button> <br>connect to our github page <a href='https://github.com/isaacisack2-cell'>GitHub</a><br><button><a href='http://isaac-isack.gt.tc'>view profile</a></button>";
        $mailer->AltBody   =   "welcome to isaac lab, choose your service you want ";
        $mailer->send();

        echo "email sent to $address";

    }catch(Exception $e){
        $error = "Unknown error occured".$mailer->ErrorInfo;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts</title>
</head>
<body>
    <form action="" method="post">
        <div class="form-group">
            <label for="clientEmail">YOUR EMAIL</label>
            <input type="email" name="clientEmail" id="clientEmail" placeholder="Enter your email" required>
        </div>
        <button type="submit" name="sendBtn">SEND EMAIL</button>
    </form>
</body>
</html>