<?php
include 'connection.php';

if (isset($_POST['customer_id'])) {
    $id = $_POST['customer_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $nic = $_POST['nic'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];

    $query = "UPDATE customer SET name='$name', email='$email', phone='$phone', nic='$nic', address='$address', gender='$gender' WHERE customer_id='$id'";
    if (mysqli_query($con, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Customer updated successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update customer: ' . mysqli_error($con)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>

