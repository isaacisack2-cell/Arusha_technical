<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            height: 100vh;
            background-color: turquoise;
            padding: 100px;
        }

        fieldset{
            border-radius: 20px;
            box-shadow: 0 0 40px;
            border: none;
            background: rgba(255, 255, 255, 0.486);
            backdrop-filter: blur(20px);
            padding: 20px;
            }

            fieldset:hover{
                transition: all 5s ease-in-out;
                background-color: rgba(92, 80, 255, 0.596);
            }

            input{
                border: none;
                border-radius: 8px;
                width: 400px;
                height: 30px;
                outline: none;
                box-shadow: inset 3px 5px 10px rgba(0, 0, 0, 0.671);
                transition: all 0.3s ease-in;
                font-size: 16px;
                font-weight: bold;
            }
            input:focus{
                box-shadow: inset 0px 0px 0px white;
            }
    </style>
</head>
<body>
    <h1>enter new info for <?php $name ?></h1>
<form method="post">
    <fieldset>
        <label for="new_name">NEW_NAME:</label><input type="text" name="new_name" id="new_name">
        <br><br>
        <label for="new_bima">NEW_INSURANCE:</label><input type="number" name="new_bima" id="new_bima">
        <br><br>
        <label for="new_phone">NEW_PHONE:</label><input type="tel" name="new_phone" id="new_phone">
        <br><br>
        <button type="submit" name="change">UPDATE</button>
    </fieldset>
</form>

<?PHP
require "connection.php"; 
if(isset($_POST['change'])){
    echo "updating $name";  
}else{
    echo "btn ya change haija click";
}
?>
</body>
</html>