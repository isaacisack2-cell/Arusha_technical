<?php
include "config.php";

if(isset($_POST['save'])){
$conn->query("INSERT INTO foods(food_name,price)
VALUES('$_POST[food_name]','$_POST[price]')");
header("Location: foods.php");
}

if(isset($_GET['delete'])){
$conn->query("DELETE FROM foods WHERE id=$_GET[delete]");
header("Location: foods.php");
}

$edit=null;
if(isset($_GET['edit'])){
$edit=$conn->query("SELECT * FROM foods WHERE id=$_GET[edit]")->fetch_assoc();
}

if(isset($_POST['update'])){
$conn->query("UPDATE foods SET food_name='$_POST[food_name]',price='$_POST[price]' WHERE id=$_POST[id]");
header("Location: foods.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="main">
<h2>Foods</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
<input name="food_name" value="<?= $edit['food_name'] ?? '' ?>">
<input name="price" value="<?= $edit['price'] ?? '' ?>">

<button name="<?= $edit?'update':'save' ?>"><?= $edit?'Update':'Save' ?></button>
</form>

<table>
<tr><th>ID</th><th>Food</th><th>Price</th><th>Action</th></tr>

<?php
$res=$conn->query("SELECT * FROM foods");
while($r=$res->fetch_assoc()){
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['food_name'] ?></td>
<td><?= $r['price'] ?></td>
<td>
<a class="btn edit" href="?edit=<?= $r['id'] ?>">Edit</a>
<a class="btn delete" href="?delete=<?= $r['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>