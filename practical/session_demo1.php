<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>demo 1</title>
</head>
<body>
    <?php 
        $_SESSION["name"] = "isaac";
        $_SESSION["course"] = "IT";
        echo "session has set succesfully <br>";
    ?>
</body>
</html>