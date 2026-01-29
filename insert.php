<?php
include "db.php";

$name = $_POST['name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$display = $_POST['display'];

$sql = "INSERT INTO products(name,price,quantity,display)
VALUES('$name','$price','$quantity','$display')";

mysqli_query($conn,$sql);
header("Location: view.php");
?>
