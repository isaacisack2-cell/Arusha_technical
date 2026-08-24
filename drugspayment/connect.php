<?php

$conn = new mysqli("localhost","root","","drug_payment");
if(!$conn){
    die("connection failed error".mysqli_connect_error());
}
