<?php
require_once '../connection.php';

if (isset($_GET['location_id'])) {
    $location_id = intval($_GET['location_id']);
    $sql = "SELECT one_way_single, return_trip_single, one_way_double, return_trip_double 
            FROM distance_based_pricing WHERE id = $location_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>
