<?php
$connection=mysqli_connect("localhost","isaac","isaacisack206","telcom");
if(!$connection){
    die("failed to connect bro".mysqli_connect_error());
}
if(isset($_POST['submit'])){
    $pin = $_POST['pin'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO vouchers (pin_number,amount) values ('$pin','$amount')";
    if(mysqli_query($connection,$sql)){
        echo "<div style='background-color:green;color:white;padding:20px;'>";
        echo "<h1>mnyama isaac</h1>";
        echo "<h3>form submitted succesfull<i class='bx bx-tick'></i></h3>";
        echo "<a href='voucher.html'>enter another voucher</a>";
    }else{
        echo "sorry bro there is problem";
        mysqli_error($connection);
    }
}
?>