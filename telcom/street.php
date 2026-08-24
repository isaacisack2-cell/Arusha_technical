<?php
$conn = mysqli_connect("localhost","isack","","telcom");
if(!$conn){
    die("failed to link bro".mysqli_connect_error());
}
if(isset($_POST['submit'])){
    $house_number = $_POST['number'];
    $house_area = $_POST['area'];
    $owner_name = $_POST['owner'];

    $sql = "INSERT INTO street(house_no,house_area,owner_name) values ('$house_number','$house_area','$owner_name')";
if(mysqli_query($conn,$sql)){
    echo "<div style='background-color:green;'>";
    echo "<h1 style='color:blue;'> YOUR HOUSE NUMBER $house_number IS REGISTERED SUCCESSFULL</h1>";
    echo "<p><hr>owner is $owner_name will be notified soon</p>";
    echo "<br><br><hr>sign another house <a href='street.html'>here</a>";
}
else{
    echo "<div style='color:red;'><h1> THIS SERVICE IS NOT REACHABLE NOW </h1></div>".mysqli_error($conn);
}
}

?>