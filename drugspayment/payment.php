<?php
session_start();
require "connect.php";
include "link.php";
$id = $_GET['id'];
$sql = "UPDATE drugs SET status='sold' WHERE drug_ssn=$id";

if(mysqli_query($conn,$sql)){
    $message = "PURCHASING DRUG SUCCESS";
}else{
    $message = "FAILED TO PURCHASE A DRUG";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>payment</title>
</head>
<body>
    <?php if(isset($message)): ?>
    <h1><?= $message ?></h1>
    <?php endif; ?>

    <a href="drugs.php">BACK</a>
</body>
</html>