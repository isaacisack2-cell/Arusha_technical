<?php
include "config.php";

if(isset($_POST['save'])){
$food=$conn->query("SELECT * FROM foods WHERE id=$_POST[food_id]")->fetch_assoc();
$total=$food['price']*$_POST['qty'];

$conn->query("INSERT INTO orders(food_id,qty,total)
VALUES('$_POST[food_id]','$_POST[qty]','$total')");
header("Location: orders.php");
}

if(isset($_GET['delete'])){
$conn->query("DELETE FROM orders WHERE id=$_GET[delete]");
header("Location: orders.php");
}

$edit=null;
if(isset($_GET['edit'])){
$edit=$conn->query("SELECT * FROM orders WHERE id=$_GET[edit]")->fetch_assoc();
}

if(isset($_POST['update'])){
$food=$conn->query("SELECT * FROM foods WHERE id=$_POST[food_id]")->fetch_assoc();
$total=$food['price']*$_POST['qty'];

$conn->query("UPDATE orders SET food_id='$_POST[food_id]',qty='$_POST[qty]',total='$total' WHERE id=$_POST[id]");
header("Location: orders.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="main">
<h2>Orders</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
<input name="food_id" value="<?= $edit['food_id'] ?? '' ?>">
<input name="qty" value="<?= $edit['qty'] ?? '' ?>">

<button name="<?= $edit?'update':'save' ?>"><?= $edit?'Update':'Order' ?></button>
</form>

<table>
<tr><th>ID</th><th>Food</th><th>Qty</th><th>Total</th><th>Action</th></tr>

<?php
$res=$conn->query("SELECT * FROM orders");
while($r=$res->fetch_assoc()){
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['food_id'] ?></td>
<td><?= $r['qty'] ?></td>
<td><?= $r['total'] ?></td>
<td>
<a class="btn edit" href="?edit=<?= $r['id'] ?>">Edit</a>
<a class="btn delete" href="?delete=<?= $r['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>