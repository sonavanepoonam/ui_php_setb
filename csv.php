<?php
include 'db.php';
header("Content-type=text/csv");
header("Content-disposition:attachment;filename=add.csv");
$output=fopen("php://output","w");
fputcsv($output,array("id","name","city","address","phone"));
$result=$conn->query("select * from user");
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}
?>