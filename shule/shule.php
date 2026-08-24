<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shule yetu.org</title>
    <style>
        body{
            background: radial-gradient(circle at bottom left, black,grey);
            height: 100vh;
            color: white;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        fieldset{
            width: 300px;
            height: 200px;
            border: 2px solid goldenrod;
            border-radius: 20px;
            padding: 0;
        }

        fieldset legend{
            color:red;
            font-weight:bold;
        }

        button{
            width: 100%;
            color: white;
            background-color: green;
            padding: 20px;
            border: none;
            box-shadow: 0 0 20px greenyellow;
            border-radius: 30px;
            position: relative;
            bottom:2px;
        }

        label{
            margin-top: 20px;
            width: 100px;
        }
    </style>
</head>
<body><div class="container">
    <form action="" method="post">
        <fieldset>
            <legend>SIGN IN FORM</legend>
            <label for="name">NAME: <input type="text" name="name" id="name"></label>
            <br>
            <label for="marks">marks: <input type="number" name="marks" id="marks"></label>
            <br>
            <button type="submit">add results</button>
        </fieldset>
    </form>

    <?php
    $conn = mysqli_connect("localhost","isaac","isaacisack206","school");
    
    if(!$conn){
        die("connection imefeli due to ".mysqli_connect_error());
    }

    if($_SERVER['REQUEST_METHOD']=='POST'){
        $name = $_POST['name'];
        $marks = $_POST['marks'];

        $sql = "INSERT INTO shule (name,marks) values('$name','$marks')";

        if(mysqli_query($conn,$sql)){
            echo "<p style='color:green;font-size:3rem;'>hongera matokeo ya $name yamekusanywa vizuri</p>";
        }else{
            echo "<p style='color:red;font-size:4rem;'>tumeshindwa kuhifadhi data za $name</p>.mysql_error($conn)";
        }
    }
    ?>
    </div>
</body>
</html>