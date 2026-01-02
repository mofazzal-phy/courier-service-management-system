<?php
include 'server/inc/connection.php'; // Include your database connection file

$start_area = $_POST['start_area'];
$end_area = $_POST['end_area'];

$query = "SELECT price FROM price_table WHERE start_area = '$start_area' AND end_area = '$end_area' AND is_deleted = 0";
$result = mysqli_query($con, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode(['price' => $row['price']]);
} else {
    echo json_encode(['price' => 0]);
}
?>
