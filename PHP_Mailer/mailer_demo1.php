<?php
require "vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
try{
    //server
    $mail->isSMTP();
    $mail->Host         =   "smtp.gmail.com";
    $mail->SMTPAuth     =   true;
    $mail->Username     =   "isaacisack2@gmail.com";
    $mail->Password     =   "hdfb lqlu vadx sekd";
    $mail->SMTPSecure   =   PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port         =   587;

    //recipients
    $mail->setFrom("isaacisack2@gmail.com","Isaac Technologies");
    $mail->addAddress("isaacisack350@gmail.com");

    //contents
    $mail->isHTML(true);
    $mail->Subject  =   "testinf email";
    $mail->Body     =   "<h1>HELLO FROM <b>ISAAC LABS</b></h1><kbd>Your welcome</kbd><hr><p>We saw your contact from our website so much welcome for services</p><button>Select Service</button>";
    $mail->AltBody  =   "welcome to isaac lab, choose your service you want";

    //sending
    $mail->send();
    echo "Email is sent successfully";

}catch(Exception $e){
    $error = "Unknown error occured".$mail->ErrorInfo;
}

?>