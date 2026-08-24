<?php
require "connect.php";
if(isset($_POST['edit'])){
    $id = $_POST['drug_id'];
    $name = $_POST['drug_name'];
    $ammount = $_POST['ammount'];

    try{
        $sql = "UPDATE drugs SET drug_name='$name',ammount=$ammount WHERE drug_ssn=$id";
        $result = mysqli_query($conn,$sql);
        if($result){
            $message = "ANIMAL updated successfully";
        }
    }catch(Exception $e){
        $error = "no animal found with that id".$e->getMessage();
    }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{--color:#00ff00;}
        body{background: #000000;color:var(--color);font-weight: bold;display: flex;flex-direction: column;align-items: center;justify-content: center;height:100vh;}
        #message{color:#00ff00;font-family: 'Times New Roman', Times, serif;font-size: 20px;font-weight: bold;}
        #error{color:#ff0000;font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;font-size: 25px;font-weight: 900;}
        form{width: 50%;height: auto;padding: 30px;border: 3px solid var(--color);box-shadow: 0 0 30px var(--color);border-radius: 30px;}
        form input{width:90%;height: 35px;border-radius: 14px;padding-left: 15px;border: none;outline: none;color:#000000;font-size:16px;font-weight:bold;background: rgba(237, 238, 238, 0.74);}
        #edit{width: 30%;margin-right: 20px;border:3px solid var(--color);border-radius: 10px;height: 40px;background: none;color: var(--color);font-weight: bold;}
        form input:hover,form input:focus{transition:all 0.5s;border-radius: 0;background-color: whitesmoke;color: black;}
        #cancel{width: 30%;margin-left: 20px;border:3px solid #ff0000;border-radius: 10px;height: 40px;background: none;color: #ff0000;font-weight: bold;}
        #edit:hover{transition:all 0.7s ease-in;background: var(--color);color:black;box-shadow: 0 0 10px var(--color);}
        #cancel:hover{transition:all 0.7s ease-in;background:red;color:black;box-shadow: 0 0 10px red;}
        #btn{display: flex;justify-content:end;}
    </style>
</head>
<body>
    <?php if(isset($message)): ?>
        <h2 id="message"><?= $message ?></h2>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <h2 id="error"><?= $error; ?></h2>
    <?php endif; ?>

<form method="post">
    <h1>EDIT DRUG INFORMATIONS HERE</h1>
    drug_id: <input type="number" name="drug_id" placeholder="enter drug id to edit" required>
    <br><br>
    drug name: <input type="text" name="drug_name" placeholder="edit drug name">
    <br><br>
    ammount: <input type="number" name="ammount" placeholder="edit drug cost">
    <br><br>
    <button type="submit" name='edit' id="edit">EDIT</button><a href="drugs.php"><button type="button" id="cancel">CANCEL</button></a>
    <br>
    <div id="btn"><a href="drugs.php">BACK</a></div>
</form>
<br><br>
</body>
</html>