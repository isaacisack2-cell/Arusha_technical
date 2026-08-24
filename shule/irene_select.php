<?php
$conn = new mysqli("localhost","isaac","isaacisack206","school");
if(!$conn){
    die("connection imefeli mzee".$conn->connect_err());
}

$sql = "SELECT * FROM shule";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "{$row['marks']}  |   {$row['name']}";
        echo"<br><hr>";
    }
}else{
    echo "haijapata result";
}