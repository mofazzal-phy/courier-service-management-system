<?php
include 'admin.php'; // include database connection

$start_area = $_POST['start_area'];
$end_area = $_POST['end_area'];
$price = $_POST['price'];
$weight = $_POST['weight'];

$sql = "INSERT INTO price_table (start_area, end_area, price, weight) VALUES ('$start_area', '$end_area', '$price', '$weight')";
mysqli_query($con, $sql);

echo "Success";
?>
