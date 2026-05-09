<?php

include "db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$quantity = $_POST['quantity'];
$weight = $_POST['weight'];

$sql = "INSERT INTO customers
(name, phone, address, quantity_num, weight_type)
VALUES
('$name','$phone','$address','$quantity','$weight')";

mysqli_query($conn, $sql);

header("Location: index.php");
exit();

?>
