<?php
$conn = mysqli_connect("localhost","isaac","isaacisack206","isack");

if(!$conn){
    die("sorry isaac there is an error ".mysqli_connect_error());
}

$sql = "SELECT * FROM members";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
echo "<h1 style='background-color:red;color:white;'>GROUP TWO MEMBERS</h2>";

while($row=mysqli_fetch_assoc($result)){
echo "first_name:".$row["first_name"]." last_name:".$row["last_name"]." adno:".$row["adno"]."   age:".$row["age"]."<br>";
echo "---------------------------------------------------------------------"."<br>";
}
}
else{
    echo "sorry there is no data in your database";
}

mysqli_close($conn);
?>