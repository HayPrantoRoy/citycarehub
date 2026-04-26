<?php
include "../connection.php";

if (isset($_POST['request_id'], $_POST['staff_id'])) {
    $order_id = intval($_POST['request_id']);
    $staff_id = intval($_POST['staff_id']);

    $sql = "UPDATE city_ride_request SET staff_id = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $staff_id, $order_id);

    if ($stmt->execute()) {
        echo "Staff updated successfully.";
    } else {
        echo "Failed to update staff.";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
