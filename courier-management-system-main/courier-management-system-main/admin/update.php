<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $value = $_POST['value'];
    $price_id = $_POST['price_id'];
    $column = $_POST['column'];
    $table = $_POST['table'];
    $id_column = $_POST['id_column'];

    $query = "UPDATE $table SET $column = '$value' WHERE $id_column = '$price_id'";
    if (mysqli_query($con, $query)) {
        echo "Success";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
