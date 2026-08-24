<?php
session_start();
require "connect.php";
include "link.php";

if(!isset($_COOKIE['username']) && !isset($_SESSION['user'])){
    header("location:login.php");
}
$sql = "SELECT * FROM drugs ORDER BY drug_ssn DESC";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result) < 1){
    $message = "there is no drug on database";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drugs</title>
    <style>
        .header button{border:none;width:400px;height:40px;border-radius:10px;font-size:16px;color:white;font-weight:bold;}
        .header a{display:flex;justify-content:end;text-decoration:none;}
        .message-box{color:red;font-size: 20px;font-weight: bold;font-family: Arial, Helvetica, sans-serif;}
        table{width: 85%;margin: 30px;font-size: 20px;}
        a:hover{transition: all 1s;text-decoration: underline;}
    </style>
</head>
<body>
    <div class="header"><h1>WELCOME <?php echo strtoupper($_COOKIE['username']); ?> INTO NEW PAGE OF THE SYSTEM</h1>
<a href="log_out.php"><button style='background-color:darkred;'>LOG OUT</button></a>
</div>
    <?php if(isset($message)): ?>
        <div class="message-box"><?= $message; ?></div>
    <?php endif; ?>
    <table cellpadding="10" border="2">
        <tr><th>ID</th>
            <th>DRUG NAME</th>
            <th>DRUG WEIGHT(ML/gm)</th>
            <th>FOR AGE OF</th>
            <th>AMMOUNT(TSH)</th>
            <th>STATUS</th>
            <th>ACTION</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr id="row">
                <td><?= $row["drug_ssn"]; ?></td>
                <td><?= $row["drug_name"]; ?></td>
                <td><?= $row['drug_weight']; ?></td>
                <td><?= $row['for_age_of']."\t"; ?> years</td>
                <td><?= $row['ammount']; ?></td>
                <td><?= $row['status']; ?></td>
                <td>
                    <a href="payment.php?id=<?= $row['drug_ssn']; ?>"><button type="button" name="pay">PAY FOR DRUG</button></a>
                </td>
            </tr>
            <?php endwhile; ?>
    </table>
<br>
    <?php if(isset($_COOKIE['role']) && $_COOKIE['role'] == "admin"): ?>
        <h3><a href="update.php">click here </a>to edit a drug</h3>
    <?php endif; ?>
</body>
</html>