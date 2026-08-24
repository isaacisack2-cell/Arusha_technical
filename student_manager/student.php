<?php
#tring for connection
require "connection.php";

#code block ya ku add to database
if(isset($_POST['add'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $program = $_POST['program'];
    $year = $_POST['year'];
    try{
        $sql = $pdo->prepare("INSERT INTO students(id,name,program,year) VALUES (:id,:name,:program,:year)");
        $sql->execute([
            ':id' => $id,
            ':name' => $name,
            ':program' => $program,
            ':year' => $year
        ]);
        $date = Date("Y-m-d");
        $message = "registration for $name completed on $date";
    }catch(EXCEPTION $e){
        echo "kuna error ".$e->getMessage();
    }
}

#code block ya kama delete imebonyezwa
try{
if(isset($_GET['futa'])){
    $sql=$pdo->prepare("DELETE FROM students where id=:id");
    $sql->execute([':id'=>$_GET['futa']]);
    $message = "student deleted";
}}catch(PDOException $e){
    echo "error".$e->getMessage();
}

#code block ya ku show all students from database
$sql=$pdo->prepare("SELECT * FROM students ORDER BY id ASC");
$sql->execute();
$result = $sql->fetchAll();

#code block ya kama update imebonyezwa
$updated_student = NULL;
if(isset($_GET['edit'])){
    $sql = $pdo->prepare("SELECT * FROM students WHERE id=:id");
    $sql->execute([':id'=>$_GET['edit']]);
    $updated_student = $sql->fetch();
}

#code block ya ku update taarifa
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $program = $_POST['program'];
    $year = $_POST['year'];
    $sql = $pdo->prepare("UPDATE students set name=:name, program=:program, year=:year where id=:id");
    $sql->execute([
        ':name' => $name,
        ':program' => $program,
        ':year' => $year,
        ':id' => $id
    ]);
    header("refresh:0");
    $message = "student $name updated";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student-manager ATC</title>
    <style>
        body{
            background-color:chocolate;
            height:100vh;
            padding:25px;
            color:white;
        }

        table{
            background-color:black;
            /*color:blue;*/
            border:1px solid red;
            width:100%;
            height:max-content;
            margin:15px;
        }

        #table_header{
            color:blue;
            font-size:30px;
            font-weight:bold;
        }

        table tr:hover{
            background-color:gray;
            color:black;
            font-size:25px;
        }

        button{
            background-color:blue;
            padding:15px;
            border:none;
            border-radius:10px;
        }

        button:hover{
            box-shadow:0 0 20px black;
            transition:all 0.5s ease;
            transform:scale(1.04);
            background-color:green;
            color:white;
            font-size:14px;
            font-weight:900;
        }

        .delete{
            background-color:red;
        }

        form{
            width:400px;
            height:auto;
            border-radius:8px 20px;
            box-shadow:0 0 10px white;
            background-color:orange;
            backdrop-filter:blur(8px);
            margin:20px;
            padding:20px 25px 20px 70px;
            
        }

        form input{
            width:90%;
            height:30px;
            border-radius:20px;
            box-shadow:inset 5px 5px 20px black;
            border:none;
            transition:all 0.5s ease-in;
            font-size:17px;
            font-weight:500;
            padding-left:20px;
        }
        form input:focus,form input:hover{
            outline:none;
            border-radius:1px;
            box-shadow:inset 0px 0px 0px white;
        }

        form button{
            margin-right:20px;
            background-color:cyan;
            transition:all 1s ease;
            border-radius:30px;
            width:100px;
        }
    </style>
</head>
<body>
    <a href="login.php"><button>ADMIN PANEL</button></a>
    <h1>ATC STUDENT MANAGER</h1>
    <!--regiatration form-->
        <form method="post">
            <label for="id">ID:</label><input type="number" name="id" id="id" placeholder="your admission number" required>
            <br><br>
            <label for="name">NAME:</label><input type="text" name="name" id="name" placeholder="enter your name" required>
            <br><br>
            <label for="program">PROGRAM:</label><input type="text" name="program" id="program" placeholder="enter your course" required>
            <br><br>
            <label for="year">YEAR:</label><input type="number" name="year" id="year" placeholder="education year" value="2026" required>
            <br><br>
            <button type="submit" name="add">➕ ADD</button>
        </form>
    <?php if(isset($message)): ?>
    <h1><?= $message ?></h1>
    <?php endif; ?>
    
    <h3>TOTAL STUDENTS:<?= count($result) ?></h3>
    <!--updating form-->
    <?php if($updated_student): ?>
        <h1>UPDATE STUDENT INFO</h1>
        <form method="post">
            <input type="hidden" name="id" value="<?= $updated_student['id'] ?>"><br><br>
            <input type="text" name="name" value="<?= $updated_student['name']  ?>" ><br><br>
            <input type="text" name="program" value="<?= $updated_student['program'] ?>"><br><br>
            <input type="number" name="year"  value="<?= $updated_student['year'] ?>"><br><br>
            <button type="submit" name="edit">✏ EDIT</button><a href="student.php"><button type="button">cancel</button></a>
        </form>
    <?php endif; ?>

    <!-- table ya students wote -->
     <table border='2' cellpadding='10'>
        <tr id="table_header">
            <td>ID</td>
            <td>NAME</td>
            <td>PROGRAME</td>
            <td>YEAR</td>
            <td>REGISTERED ON</td>
            <td>ACTION</td>
        </tr>
        <?php foreach($result as $row): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['program']; ?></td>
            <td><?= $row['year']; ?></td>
            <td><?= $row['registered_on']; ?></td>
            <td>
                <a href="student.php?edit=<?= $row['id'] ?>"><button class="update">📝 UPDATE</button></a>
                <a href="student.php?futa=<?= $row['id'] ?>" onclick="return confirm('are you sure want to delete this student?')"><button class="delete">🚮 DELETE</button></a>
            </td>
        </tr>
        <?php endforeach; ?>
     </table>
</body>
</html>