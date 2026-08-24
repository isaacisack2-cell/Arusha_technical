<?php
$conn = mysqli_connect("localhost","isaac","isaacisack206","isack");
if(!$conn){
    die("there is a problem bro".mysqli_connect_error());
}
if(isset($_POST['submit'])){
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $age = $_POST['age'];
    $adno = $_POST['adno'];

    $sql = "INSERT INTO members (first_name,last_name,adno,age) VALUES ('$first','$last','$adno','$age')";
}
if(mysqli_query($conn,$sql)){
    echo"<div style='color:green;'>$first your officially registered into group two ";
    echo"<br>YOUR SO MUCH WELCOME";
    echo"<hr>click <a href='login.html'>here</a> to register another window is open";
}else{
    echo"<div style='color:red;'>access denied there is an error";
}

?>