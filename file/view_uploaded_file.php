<?php
require "connection.php";

$sql = $pdo->prepare("SELECT * FROM uploads ORDER BY id DESC");
$sql->execute();
$result = $sql->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view uploads</title>
    <style>
        body{background-color:rgba(0,0,0,0.7);color:white;}
        table{color:white;background:black;width:80%;margin:20px;border-radius:20px;}
    </style>
</head>
<body>
    <?php if(count($result) > 0): ?>
    <h1 style="text-align:center;font-size:3.5rem;letter-spacing:20px;">VIEW ALL UPLOADS</h1>
    <table cellpadding="10" border="2">
        <thead>
            <tr>
                <th>FILE NAME</th>
                <th>UPLOADED FILE</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
             <?php
                $images = ['jpg','jpeg','gif','png']; 
                foreach($result as $row):
                $file_path = "uploads/".$row['name'];
                $file_ext = strtolower(pathinfo($file_path,PATHINFO_EXTENSION));
            ?>
            <tr>
                <td><?= $row['name']; ?></td>
                <td>
                    <?php if(in_array($file_ext,$images)): ?>
                        <div style='width:300px;height:250px'><img src='<?= $file_path ?>' width="300px" height="240px"></div>
                    <?php else: ?>
                        <div style='font-size:14rem;'>📄</div>;
                    <?php endif; ?>
                    <a href="<?= $file_path; ?>" download data="download a file ">download file</a>
                    <a href="<?= $file_path; ?>" target="_blank">view file</a>
                </td>
                <td>
                    <a href="delete_uploaded_file.php?id=<?= $row['id']; ?>"><button type="button" id="delete" onclick="return confirm('are you sure want to delete this file');">DELETE</button></a>
                </td>
            </tr>
        </tbody>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>
    <h4>upload new file <a href="file_upload.html">HERE</a></h4>
</body>
</html>