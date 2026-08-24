<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            height:100vh;
            background:radial-gradient(circle at bottom left,blue,green,yellow);
        }

        #table{
            background-color:black;
            border:2px solid aqua;
            color:white;
            margin-top:20px;
            margin-left:5px;
            width:100%;
        }

        tr:hover{
            border:2px solid cyan;
            background-color:gray;
        }
    </style>
</head>
<body>
<?php
require_once "connection.php";
$sql = $pdo->prepare("SELECT * FROM patient");
$sql->execute();
$result = $sql->fetchAll(PDO::FETCH_ASSOC);
if($result){
    echo "<h1 style='color:blue;font-size:3rem;font-weight:bold;text-align:center;'>ST.ISAAC ALL REGISTERED PATIENTS</h1>";
    echo "<table cellpadding='10' cellspacing='1' id='table' border='2'><tr style='color:green;'><th>INSURANCE</th><th>NAME</th><th>EMAIL</th><th>PHONE</th><th>GENDER</th><th>AGE</th><th>DATE</th></tr>";
    foreach($result as $i=>$row){
        echo "<tr><td>".$row['bima']."</td><td>".$row['name']."</td><td>".$row['email']."</td><td>".$row['phone']."</td><td>".$row['gender']."</td><td>".$row['age']."</td><td>".$row['date']."</td></tr>";
    }
    echo "</table>";
    echo "<h3 style='color:red;text-align:right;'>click <a href='update.html'>here</a> to update user informations";
}else{
    echo "hakuna data yoyote<br>";
}
?>
</body></html>