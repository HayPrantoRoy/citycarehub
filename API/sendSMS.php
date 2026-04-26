<?php
include('../connection.php'); // use existing DB connection

// Fixed SMS message
$fixedMessage = "আপনার বীরগঞ্জে হোম ডেলিভারি ও রাইড শেয়ার এর জন্য কল করুন 01625622660,Download Birganj City Care App: http://bit.ly/46bfh9X";

// SMS API credentials
$smsApiUrl = 'https://www.24bulksmsbd.com/api/smsSendApi';
$customerId = 1467;
$apiKey = '5b088a562d05af032f10bc791a500edb1f25dca39d8cc';

// Get all mobile numbers of Delivery staff (comma-separated)
$sql = "SELECT GROUP_CONCAT(mobile_no SEPARATOR ',') AS mobile_numbers FROM city_staff WHERE type='Delivery' AND id=18";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $mobileNumbers = $row['mobile_numbers'];

    if (!empty($mobileNumbers)) {
        // Prepare SMS data
        $smsData = array(
            'customer_id' => $customerId,
            'api_key' => $apiKey,
            'message' => $fixedMessage,
            'mobile_no' => $mobileNumbers
        );

        // Send SMS using cURL
        $curl = curl_init($smsApiUrl);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $smsData);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        $response = curl_exec($curl);
        curl_close($curl);

        // Output API response
        echo "SMS sent to Delivery staff.<br>";
        echo "Response: " . htmlspecialchars($response);
    } else {
        echo "No mobile numbers found for Delivery staff.";
    }
} else {
    echo "Query failed: " . $conn->error;
}
?>
