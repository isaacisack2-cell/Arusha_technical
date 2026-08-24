<?php
try{
    $pdo = new PDO("mysql:host=localhost;dbname=pdodb","isaac","isaacisack206");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sql = $pdo->prepare("SELECT * FROM pdotable");
    $sql->execute();
    $result = $sql->fetchAll(PDO::FETCH_ASSOC);
    if($result){
        echo "<Table><tr><th>id</th><th>name</th><th>email</th><th>password</th><th>phone</th></tr>";
        foreach($result as $row){
            echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['password']}</td><td>{$row['phoneno']}</td>";
        }
        echo "</table>";
    }else{
        echo "bro hakuna data yoyote kwenye table yako";
    }

}catch(PDOException $e){
    echo("<h1 style='color:red;'>service can't be reached due to: </h1>".$e->getMessage());
}