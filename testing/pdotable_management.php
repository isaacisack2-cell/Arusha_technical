<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>table management</title>
</head>
<body>
    <form action="" method="post">
        <label for="choice">
            <p>CHOOSE THE NUMBER BETWEEN 1 TO 3</p>
            <ul>
                <li>1 to show all data</li>
                <li>2 to update a row</li>
                <li>3 to delete row</li>
            </ul>
        </label><br>
        <input type="number" name="choice" id="choice" value="1">
        <button type="submit" name='submit'>SEND</button>
    

    <?php
        if(isset($_POST['submit']) || isset($_POST['delete']) || isset($_POST['update'])){
            $choice = $_POST['choice'];
            if($choice > 3 || $choice < 1){
                die("invalid choice bro");
            }
            else{
                if($choice == 1){
                    try{
                            $pdo = new PDO("mysql:host=localhost;dbname=pdodb","isaac","isaacisack206");
                            $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                            $sql = $pdo->prepare("SELECT * FROM pdotable");
                            $sql->execute();
                            $result = $sql->fetchAll(PDO::FETCH_ASSOC);
                            if($result){
                                echo "<h1 STYLE='color:red;background-color:black;width:80%;text-spacing:10px;'>CURRENT USERS</h1>";
                                echo "<table border='1' style='color:blue;background-color:black;border:3px doted red;width:90%;margin-top:20px;' cellpadding='10px' cellspacing='1px'>
                                <tr>
                                    <th>ID</th>
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>PASSWORD</th>
                                    <th>PHONE NUMBER</th>
                                </tr>";
                                foreach($result as $row){
                                    $hashed = password_hash($row['password'],PASSWORD_DEFAULT);
                                    echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>$hashed</td>
                                    <td>{$row['phoneno']}</td>
                                    ";
                                }
                            }

                    }catch(PDOException $e){
                        echo "<h1 style='color:red;'>sorry bro kuna kuna shida hapa soma maelezo: </h1>".$e->getMessage();
                    }
                }elseif($choice == 2){
                    try{
                        $pdo = new PDO("mysql:host=localhost;dbname=pdodb","isaac","isaacisack206");
                        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                        echo "<h2 style='color:yellow';>unataka kubadilisha taarifa za nani</h2>
                        <input type='text' name='badilisha' placeholder='andika jina lake hapa'>
                        <button type='submit' name='update'>UPDATE</button>
                        ";
                        if(isset($_POST['update'])){
                            echo "<input type='hidden' value='2' name='choice'";
                            $sql = $pdo->prepare("SELECT * FROM pdotable WHERE name=:jina");
                            $sql->execute([':jina'=>$_POST['badilisha']]);
                            $ipo = $sql->fetchAll(PDO::FETCH_ASSOC);
                            if(count($ipo)>0){
                                echo "<table style='background-color:darkblue;color:green;border:3px dotted red;width:90%;margin-top:20px;' cellpadding='20px' border='2' cellspacing='1px'>
                                <tr>
                                    <th>ID</th>
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>PASSWORD</th>
                                    <th>PHONE NUMBER</th>
                                </tr>
                                ";
                                foreach($ipo as $row){
                                    echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['password']}</td>
                                    <td>{$row['phoneno']}</td>
                                    ";
                                }
                            }else{
                                echo "hakua taarifa zozote za usajili wa {$_POST['badilisha']}";
                            }
                        }

                    }catch(PDOException $e){
                        echo "kuna shida ya: ".$e->getMessage();
                    }
                }elseif($choice == 3){
                    try{
                            $pdo = new PDO("mysql:host=localhost;dbname=pdodb","isaac","isaacisack206");
                            $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                            echo("<h1 style='color:red'>DELETE USER ☠💀</h1><br>");
                            echo("<input type='number' name='futa_id' placeholder='enter user id'><button type='submit' name='delete'>DELETE</button><br> ");
                            if(isset($_POST['delete'])){
                                echo "button clicked";
                                $sql = $pdo->prepare("SELECT * FROM pdotable WHERE id=:id");
                                $sql->execute([':id'=>$_POST['futa_id']]);
                                $majibu = $sql->fetchAll(PDO::FETCH_ASSOC);
                                if($majibu && count($majibu)>0){
                                    echo "user with id ".$_POST['futa_id']." name is: ".$majibu[0]['name']."will be removed";
                                }else{
                                    echo "hakupatikana user mwenye id ya:".$_POST['futa_id'];
                                }
                            }
                    }catch(PDOException $e){
                        echo "sorry bro kuna tatizo la: ".$e->getMessage();
                    }
                }
            }
        }
    ?>
    </form>
</body>
</html>