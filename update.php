<?php
include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$display = $_POST['display'];

mysqli_query($conn,"UPDATE products SET
name='$name', price='$price', quantity='$quantity', display='$display'
WHERE id=$id");

header("Location: view.php");
?>
