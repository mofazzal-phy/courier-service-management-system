<?php

function deleteDataTables($data) {
    include 'connection.php';

    $id_fild =  $data['id_fild'];
    $id =  $data['id'];
    $table = $data['table'];

    $sql = "UPDATE $table SET is_deleted = '1' WHERE $id_fild = '$id'";
    return mysqli_query($con, $sql);    
}


function permanantDeleteDataTable($data) {
    include 'connection.php';

    $id_fild =  $data['id_fild'];
    $id =  $data['id'];
    $table = $data['table'];

    $sql = "DELETE FROM $table WHERE $id_fild = '$id'";
    return mysqli_query($con, $sql);    
}


function deleteData($request_id) {
    include 'connection.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_request_id']))
    {
        $request_id = $_POST['delete_request_id'];
        $sql = "DELETE FROM request WHERE request_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $request_id);
        
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

   
}




function deleteAllCartItems($customer_id) {
    include 'connection.php';

    $sql2 = "DELETE FROM cart WHERE customer_id = $customer_id";
    return mysqli_query($con, $sql2);
}




?>