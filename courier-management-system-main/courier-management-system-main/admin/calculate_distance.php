<?php
include 'admin.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_area = $_POST['start_area'];
    $end_area = $_POST['end_area'];

    // Fetch distances from database
    $start_area_query = "SELECT distance_from_start FROM areas WHERE area_id = $start_area";
    $end_area_query = "SELECT distance_from_start FROM areas WHERE area_id = $end_area";

    $start_area_result = mysqli_query($conn, $start_area_query);
    $end_area_result = mysqli_query($conn, $end_area_query);

    if ($start_area_result && $end_area_result) {
        $start_area_row = mysqli_fetch_assoc($start_area_result);
        $end_area_row = mysqli_fetch_assoc($end_area_result);

        $start_distance = $start_area_row['distance_from_start'];
        $end_distance = $end_area_row['distance_from_start'];

        $total_distance = abs($end_distance - $start_distance);
        $price_per_km = 2;
        $total_price = $total_distance * $price_per_km;

        echo $total_price;
    } else {
        echo "Error calculating distance.";
    }
}
?>
