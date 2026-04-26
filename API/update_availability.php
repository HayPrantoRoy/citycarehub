<?php
require_once '../connection.php';

if (isset($_POST['staff_id']) && isset($_POST['is_available'])) {
    $staff_id = (int) $_POST['staff_id'];
    $is_available = (int) $_POST['is_available'];

    $sql = "UPDATE city_staff SET is_available = $is_available WHERE id = $staff_id";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Availability updated."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Update failed: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid input."]);
}

$conn->close();
?>
