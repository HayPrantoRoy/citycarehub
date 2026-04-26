<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => false,
        "message" => "Only POST method allowed"
    ]);
    exit;
}

require_once "SmsHelper.php";

// Get POST data (JSON or form-data)
$data = json_decode(file_get_contents("php://input"), true);

$number  = $data['number']  ?? $_POST['number']  ?? '';
$message = $data['message'] ?? $_POST['message'] ?? '';

// Validation
if (empty($number) || empty($message)) {
    echo json_encode([
        "status" => false,
        "message" => "Number and message are required"
    ]);
    exit;
}

$sms = new SmsHelper();

/**
 * Choose which SMS service you want
 * Option 1: SendSMS (24bulksmsbd)
 * Option 2: sms_send (bulksmsbd)
 */

//$response = $sms->SendSMS($number, $message);
$response = $sms->sms_send($number, $message);

echo json_encode([
    "status" => true,
    "message" => "SMS request sent",
    "response" => $response
]);
