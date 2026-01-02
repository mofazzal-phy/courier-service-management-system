<?php
include 'connection.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $query = "DELETE FROM customer WHERE customer_id='$id'";
    if (mysqli_query($con, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Customer deleted successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete customer: ' . mysqli_error($con)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>

