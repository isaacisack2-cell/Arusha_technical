<?php
include "config.php";

if(isset($_POST['save'])){
$conn->query("INSERT INTO suppliers(name,phone)
VALUES('$_POST[name]','$_POST[phone]')");
header("Location: suppliers.php");
}

if(isset($_GET['delete'])){
$conn->query("DELETE FROM suppliers WHERE id=$_GET[delete]");
header("Location: suppliers.php");
}

$edit=null;
if(isset($_GET['edit'])){
$edit=$conn->query("SELECT * FROM suppliers WHERE id=$_GET[edit]")->fetch_assoc();
}

if(isset($_POST['update'])){
$conn->query("UPDATE suppliers SET name='$_POST[name]',phone='$_POST[phone]' WHERE id=$_POST[id]");
header("Location: suppliers.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="main">
<h2>Suppliers</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
<input name="name" value="<?= $edit['name'] ?? '' ?>">
<input name="phone" value="<?= $edit['phone'] ?? '' ?>">

<button name="<?= $edit?'update':'save' ?>"><?= $edit?'Update':'Save' ?></button>
</form>

<table>
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Action</th></tr>

<?php
$res=$conn->query("SELECT * FROM suppliers");
while($r=$res->fetch_assoc()){
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['name'] ?></td>
<td><?= $r['phone'] ?></td>
<td>
<a class="btn edit" href="?edit=<?= $r['id'] ?>">Edit</a>
<a class="btn delete" href="?delete=<?= $r['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>