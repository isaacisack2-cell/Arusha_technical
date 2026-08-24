<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin panel</title>
</head>
<body>
    <form action="" method="post">
        <h1>enter admin details</h1>
        <label for="name"><input type="text" name="name" id="name" placeholder="enter admin name"></label>
        <br><br>
        <label for="pass"><input type="password" name="pass" id="pass" placeholder="enter admin password"></label>
        <br><br>
        <button type="submit" name="submit">ENTER</button>
    </form>
    <?php
        require "connection.php";

        if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $pass = $_POST['pass'];
        if(empty($name) || empty($pass)){
            die("forget to write name/pass");
        }
            if($pass == "isaacisack206" && $name == "isaac"){
                $sql = "SELECT * FROM patient";
                $result = mysqli_query($conn,$sql);
                if(mysqli_num_rows($result) > 0){
                    echo "<h1 style='font-size:3rem;color:green;'>TAARIFA ZA WAGONJWA WOTE</h1>";
                    echo "<table cellpadding='10' cellspacing='0' style='color:red;background-color:black;border:5px dotted blue;margin:40px;'><tr><th>BIMA</th><th>JINA</th><th>EMAIL</th><th>PHONE</th><th>GENDER</th><th>AGE</th><th>REG-DATE</th></tr>";
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr><td>{$row['bima']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['phone']}</td><td>{$row['gender']}</td><td>{$row['age']}</td><td>{$row['date']}<td></tr>";
                    }
                    echo "</table>";
                }
            }else{
                echo "fool";
            }
        }
    ?>
</body>
</html>