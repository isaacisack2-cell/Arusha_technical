<?php
if(isset($_POST['submit'])){
    $message = htmlspecialchars($_POST['comment']);
    file_put_contents("comment.txt",$message."\n",FILE_APPEND);


    $file_name = $_FILES["myfile"]['name'];
    echo $file_name;
    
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
    <form action="" method="post" enctype="multiparty/form-data">
        <label for="file">UPLOAD FILE</label><br><input type="file" name="myfile" id="file">
        <br><br>
        <label for="comment">COMMENT:</label><br><textarea name="comment" id="comment" cols="30" rows="10"></textarea>
        <br><br>
        <button type="submit" name="submit">SUBMIT</button>
    </form>
</body>
</html>