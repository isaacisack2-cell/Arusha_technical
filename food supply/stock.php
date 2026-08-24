<?php
include "config.php";

if(isset($_POST['save'])){
$conn->query("INSERT INTO stock(food_id,quantity)
VALUES('$_POST[food_id]','$_POST[quantity]')");
header("Location: stock.php");
}

if(isset($_GET['delete'])){
$conn->query("DELETE FROM stock WHERE id=$_GET[delete]");
header("Location: stock.php");
}

$edit=null;
if(isset($_GET['edit'])){
$edit=$conn->query("SELECT * FROM stock WHERE id=$_GET[edit]")->fetch_assoc();
}

if(isset($_POST['update'])){
$conn->query("UPDATE stock SET food_id='$_POST[food_id]',quantity='$_POST[quantity]' WHERE id=$_POST[id]");
header("Location: stock.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="main">
<h2>Stock</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
<input name="food_id" value="<?= $edit['food_id'] ?? '' ?>">
<input name="quantity" value="<?= $edit['quantity'] ?? '' ?>">

<button name="<?= $edit?'update':'save' ?>">Save</button>
</form>

<table>
<tr><th>ID</th><th>Food ID</th><th>Qty</th><th>Action</th></tr>

<?php
$res=$conn->query("SELECT * FROM stock");
while($r=$res->fetch_assoc()){
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['food_id'] ?></td>
<td><?= $r['quantity'] ?></td>
<td>
<a class="btn edit" href="?edit=<?= $r['id'] ?>">Edit</a>
<a class="btn delete" href="?delete=<?= $r['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>