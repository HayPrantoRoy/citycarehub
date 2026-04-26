<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // DB credentials
    include "../connection.php";

    $id = intval($_POST['id']);
    $field = $_POST['field'];
    $value = $conn->real_escape_string(trim($_POST['value']));

    // Allow only editable fields
    $allowedFields = ['payment_status', 'delivery_status','Total_Price'];
    if (!in_array($field, $allowedFields)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
        exit;
    }

    $sql = "UPDATE city_order_master SET `$field` = ? WHERE id = ?";
    //echo $sql;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $value, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
