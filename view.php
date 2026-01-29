<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM products WHERE display='Yes'");
?>

<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Price</th><th>Qty</th><th>Edit</th><th>Delete</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
<td><a href="edit.php?id=<?= $row['id'] ?>">Edit</a></td>
<td><a href="delete.php?id=<?= $row['id'] ?>">Delete</a></td>
</tr>
<?php } ?>
</table>
