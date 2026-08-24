<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>your name in session is <?php echo $_SESSION["name"]; ?></h1>
    <h2>your course in session <?php echo $_SESSION["course"] ?></h2>
    <h3>useing print_r <?php print_r($_SESSION); ?></h3>
</body>
</html>