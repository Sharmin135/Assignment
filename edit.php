<?php
include "db.php";
$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<form action="update.php" method="post">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br>
Price: <input type="number" name="price" value="<?= $row['price'] ?>"><br>
Quantity: <input type="number" name="quantity" value="<?= $row['quantity'] ?>"><br>
Display:
<select name="display">
<option <?= $row['display']=="Yes"?"selected":"" ?>>Yes</option>
<option <?= $row['display']=="No"?"selected":"" ?>>No</option>
</select><br>
<button>Update</button>
</form>
