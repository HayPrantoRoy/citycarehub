<?php

$url = "http://bulksmsbd.net/api/smsapi";

$data = [
    "api_key"  => "gqRtcCdmM9tHwFWQtSn3",
    "senderid" => "8809617628474",
    "number"   => "01745830123",
    "message"  => "Hi"
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTPHEADER     => [
        "User-Agent: PostmanRuntime/7.36.0",
        "Accept: */*",
        "Connection: keep-alive",
        "Content-Type: application/x-www-form-urlencoded"
    ],
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_TIMEOUT        => 30
]);

$response = curl_exec($ch);

if ($response === false) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo $response;
}

curl_close($ch);
