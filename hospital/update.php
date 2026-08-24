<?php
require_once "connection.php";
if(isset($_POST['update'])){        //if update btn was clicked
    try{
        $bima = $_POST['bima'];
        $name = $_POST['name'];
        $sql = $pdo->prepare("SELECT * FROM patient WHERE bima=:bima AND name=:name");
        $sql->execute([
            ':bima' => $bima,
            ':name' => $name
        ]);
        if($sql->rowCount() > 0){
           require "update(1).php";
           
        }else{                  
        echo "<h1 style='color:red;font-weight:900;'>sorry couldn't find user <span style='color:blue;'>{$name}</span> with insurance <span style='color:cyan;'>{$bima}</span></h1><br>";
        echo "<button><a href='update.html'>GO BACK</a></button>";
        }

    }catch(PDOException $e){
        echo "<h3>there is an error: ".$e->getMessage()."</h3>";
    }
}else{          //if btn clicked wasn't update == delete
    try{
        $name = $_POST['name'];
        $bima = $_POST['bima'];
        #echo "<script>alert('this will delete user $name parmanent on your table \n click ok to continue');</script>";
        $sql = $pdo->prepare("DELETE FROM patient WHERE bima=:bima AND name=:name");
        $sql->execute([
            ':bima' => $bima,
            ':name' => $name
        ]);
        if($sql->rowCount() > 0){
        echo "<h1 style='color:red;'>user with name <span style='color:green;'>{$name}<span> and insurance <span style='color:blue;'>{$bima}</span> deleted successfully</h1><br>";
        echo "<button><a href='update.html'>GO BACK</a></button><br>";
        }else{
            echo "<h1 style='color:red;font-weight:900;'>sorry couldn't find user <span style='color:blue;'>{$name}</span> with insurance <span style='color:cyan;'>{$bima}</span></h1><br>";
            echo "<button><a href='update.html'>GO BACK</a></button>";
        }
    }catch(PDOException $e){
        echo "<h3>error -> ".$e->getMessage()."</h3>";
    }
}