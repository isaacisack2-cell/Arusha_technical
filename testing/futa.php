<?php
try{
$obj = new PDO("mysql:host=localhost;dbname=telcom","isack","");
$obj->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $error){
    echo "kuna shida ya:".$error->getMessage();
}