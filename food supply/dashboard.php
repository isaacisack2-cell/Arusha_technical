<?php
session_start();
if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Food Supply System</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
<h2>FOOD SUPPLY</h2>
<a href="dashboard.php">Dashboard</a>
<a href="suppliers.php">Suppliers</a>
<a href="foods.php">Foods</a>
<a href="stock.php">Stock</a>
<a href="orders.php">Orders</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h1>Welcome Admin 👨‍💻</h1>
<p>Hotel Style Food Supply System</p>
</div>

</body>
</html>