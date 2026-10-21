<?php
$host = "localhost";
$username = "isaac";
$password = "isaacisack206";
$dbname = "isaac";

try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sql = $pdo->query("SELECT * FROM students");
    $wanafunzi = $sql->fetchAll(PDO::FETCH_ASSOC);

}catch(PDOEXception $e){
    echo "error occured";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" cellpadding="20" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>JINA</th>
            <th>Umri</th>
            <th>JINSIA</th>
            <th>DEPARTMENT</th>
            <th>GPA</th>
        </tr>

        <?php if(!Empty($wanafunzi)): ?>
            <?php foreach($wanafunzi as $mwanafunzi): ?>
                <tr>
                    <td><?php echo $mwanafunzi['studentID']; ?></td>
                    <td><?= $mwanafunzi['name']; ?></td>
                    <td><?= $mwanafunzi['age']; ?></td>
                    <td><?= $mwanafunzi['gender']; ?></td>
                    <td><?= $mwanafunzi['department']; ?></td>
                    <td><?= $mwanafunzi['GPA']; ?></td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="color:#F00">NO ROW IS FOUND</td></tr>
            <?php endif; ?>
    </table>
</body>
</html>