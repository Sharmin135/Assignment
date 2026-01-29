<?php
include "db.php";
$q = $_GET['q'];

$result = mysqli_query($conn,
"SELECT * FROM products WHERE name LIKE '%$q%' AND display='Yes'");

while($row = mysqli_fetch_assoc($result)){
    echo $row['name']." - ".$row['price']."<br>";
}
?>
