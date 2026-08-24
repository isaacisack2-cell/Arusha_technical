<?php
try{
    $pdo = new PDO("mysql:host=localhost;dbname=pdodb","isaac","isaacisack206");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sql = $pdo->prepare("SELECT name,email,phoneno FROM pdotable");
    $sql->execute();
    $result = $sql->fetchAll(PDO::FETCH_ASSOC);
    if($result){
        echo "<table style='border:3px solid blue;background-color:black;color:green;' cellpadding='20px' cellspacing='1px' border='1'><tr><th>jina</th><th>barua pepe</th><th>namba ya simu</th></tr>";
        foreach($result as $row){
            echo "<tr><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['phoneno']}</td></tr>";
        }
    }else{
        echo "hakuna data yoyote kwenye table yako bro";
    }


}catch(PDOException $e){
    echo "<h3 style='color:red;'>sorry bro kuna shida ya: </h3>".$e->getMessage();
}