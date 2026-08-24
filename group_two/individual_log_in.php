<?php
$conn = mysqli_connect("localhost","isaac","isaacisack206","isack");
if(!$conn){
    die("oya kuna shida ".mysqli_connect_error());
}
if(isset($_POST['submit'])){
$name=$_POST['user_name'];
$adno=$_POST['adno'];

$sql = "SELECT * FROM members WHERE adno='$adno' AND first_name='$name'";
$result = mysqli_query($conn,$sql); 


if(mysqli_num_rows($result)>0){
    echo"<h1>welcome to group two chattings bro '$name'</h1>";
    echo "<h2>you as a members of group two </h2><h4> please continue <a href='group_all_members.php'>here</a></h4>";
    echo "<br><p>to see all of your members</p>";
}else{
    echo"<p style='color:red;font-weight:bold;font-size:3rem;'>warning bro you not a group two member</p>";
}
}
?>