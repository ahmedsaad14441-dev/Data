<?php

include "db.php";

header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=customers_data.xls");
header("Pragma: no-cache");
header("Expires: 0");

$output = "";

$output .= "
<table border='1'>

<tr>
    <th>ID</th>
    <th>الاسم</th>
    <th>رقم الهاتف</th>
    <th>العنوان</th>
    <th>العدد</th>
    <th>الوزن</th>
    <th>تاريخ الإضافة</th>
</tr>
";

$query = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");

while($row = mysqli_fetch_array($query)){

    $output .= "
    <tr>
        <td>".$row['id']."</td>
        <td>".$row['name']."</td>
        <td>".$row['phone']."</td>
        <td>".$row['address']."</td>
        <td>".$row['quantity_num']."</td>
        <td>".$row['weight_type']."</td>
        <td>".$row['created_at']."</td>
    </tr>
    ";
}

$output .= "</table>";

echo $output;

?>
