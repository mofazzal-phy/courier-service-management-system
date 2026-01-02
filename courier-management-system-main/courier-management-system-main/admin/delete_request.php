<?php
include 'connection.php';

$request_id = $_GET['id'];

$sql = "DELETE FROM request WHERE request_id = $request_id";
$result = mysqli_query($con, $sql);

header("locatin:courier.php");
mysqli_close($con);

?>