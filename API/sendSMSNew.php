<?php
include('../connection.php'); // use existing DB connection

function sms_send($numbers, $message) {
    $url = "http://bulksmsbd.net/api/smsapi";
    $api_key = "gqRtcCdmM9tHwFWQtSn3";
    $senderid = "8809617628474";

    $data = [
        "api_key" => $api_key,
        "senderid" => $senderid,
        "number" => $numbers,  // Comma-separated numbers
        "message" => $message
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}

// Get all mobile numbers of Delivery staff (comma-separated)
$sql = "SELECT GROUP_CONCAT(MobileNo SEPARATOR ',') AS mobile_numbers
FROM (
    SELECT MobileNo 
    FROM election_culb_2025_1 
    WHERE MobileNo != '' 
    LIMIT 450
) AS limited_numbers;
;";

$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $mobileNumbers = $row['mobile_numbers'];

    if (!empty($mobileNumbers)) {
        // Fixed message
        $fixedMessage = "[Birganj City Care] Home Delivery and Ride Share Service in Birganj Upazilla Call: 01625622660,Download App: http://bit.ly/46bfh9X";

        // Send SMS
        $apiResponse = sms_send($mobileNumbers, $fixedMessage);

        // Output API response
        echo "SMS sent to Delivery staff.<br>";
        echo "Response: " . htmlspecialchars($apiResponse);
    } else {
        echo "No mobile numbers found for Delivery staff.";
    }
} else {
    echo "Query failed: " . $conn->error;
}
?>
