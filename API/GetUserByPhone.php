<?php
include "../connection.php";

$phone = $_POST['phone'] ?? '';

$response = ['exists' => false];

if (!empty($phone)) {
    $stmt = $conn->prepare("SELECT full_name, address,password FROM citycare_users WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $stmt->bind_result($name, $address,$password);

    if ($stmt->fetch()) {
        $response = [
            'exists' => true,
            'name' => $name,
            'address' => $address,
            'password' => $password
        ];
    }

    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($response);
