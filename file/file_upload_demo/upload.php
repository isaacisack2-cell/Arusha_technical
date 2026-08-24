<?php

use const Dom\NOT_FOUND_ERR;

try{
$pdo = new PDO("mysql:host=localhost;dbname=upload;charset=utf8mb4","isaac","isaacisack206");
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $file_name = $_FILES['myfile']['name'];
    $temp_file = $_FILES['myfile']['tmp_name'];
    $file_size = $_FILES['myfile']['size'];
    $file_error = $_FILES['myfile']['error'];

    $dir = "uploads/";
    if(!is_dir($dir)){
        mkdir($dir,0777,true);
    }

    if($file_error == 0){
       $file_extension = strtolower(pathinfo($file_name,PATHINFO_EXTENSION));
        $allowd_extensions = array('pdf','jpg','jpeg','gif','png','txt','docx');

        if(in_array($file_extension,$allowd_extensions)){
            if($file_size <= 5*1024*1024){
                $new_file_name = uniqid('',true).".".$file_extension;
                $new_upload = $dir.$new_file_name;
                if(move_uploaded_file($temp_file,$new_upload)){
                    $sql = $pdo->prepare("INSERT INTO files(file_name) VALUES (?)");
                    if($sql->execute([$new_file_name])){
                        $message = "FILE UPLOADED SUCCESSFULLY";
                    }else{
                        $error = "[-]ERROR FAILED TO UPLOAD A FILE";
                    }
                }else{
                    $error = "can't upload a file due to unknown error";
                }
            }else{
                $error = "FILE IS TOO BIG LARGE THAN ALLOWED 5MB CAN'T BE UPLOADED";
            }
        }else{
            $error = "BAD FILE CANT BE UPLOADED";
        }
    }else{
        $error = "[UNKNOWN ERROR] fatal error has occured";
    }
}
}catch(PDOException $e){
    $error = "[-]ERROR OCCURED DURING CONNECTION ".$e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>upload file</title>
</head>
<body>
    <?php if(isset($error)): ?>
        <div class="error-box"><h1><?= $error; ?></h1></div>
    <?php endif; ?>

    <?php if(isset($message)): ?>
        <div class="error-box"><h1><?= $message ?></h1></div>
    <?php endif; ?>

    <a href="upload.html">BACK</a>
</body>
</html>