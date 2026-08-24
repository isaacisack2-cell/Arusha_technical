<?php
require "connection.php";

if(isset($_POST['register'])){
    $file_name = $_FILES['myfile']['name'];
    $tmp_name = $_FILES['myfile']['tmp_name'];
    $file_size = $_FILES['myfile']['size'];
    $file_error = $_FILES['myfile']['error'];
    $dir = "uploads/";
    $file_extension = explode(".",$file_name);
    $real_file_extension = strtolower(end($file_extension));
    $allowed_extension = array('jpg','jpeg','gif','png','pdf','pptx','docx');
    if($file_error == 0){
        if($file_size < 5000000){
            if(in_array($real_file_extension,$allowed_extension)){
                $new_file_name = uniqid("",true).".".$real_file_extension;
                $destination = $dir.$new_file_name;
                if(move_uploaded_file($tmp_name,$destination)){
                    $sql = $pdo->prepare("INSERT INTO uploads(name) VALUES (:file_name)");
                    $sql->execute([':file_name' => $new_file_name]);
                    echo "<h1 style='color:green;font-weight:bold;'>your file saved succesfull as $new_file_name into server<br><a href='file_upload.html'>click here</a> to upload another</h1>";
                    echo "<h4>view all files on this link <br><a href='view_uploaded_file.php'>www.isaacisack.com/view_uploaded_file</a></h4>";
                }else{
                    $error = "failed to save the file";
                }
            }else{
                $error = "that file is not allowed to upload only pictures and pdfs files are allowed";   
            }
        }else{
            $error = "your file is too big cant upload to server";
        }
    }else{
        $error = "There is an error during uploading a file";
    }
}

if(isset($error)){
    echo "<h1 style='color:red;font-weight:400;'>[ERROR] $error</h1>";
}