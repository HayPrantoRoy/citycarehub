<?php
class SmsHelper {
    private $apiUrl = 'https://www.24bulksmsbd.com/api/smsSendApi';
    private $customerId = 1467;
    private $apiKey = '5b088a562d05af032f10bc791a500edb1f25dca39d8cc';

    public function SendSMS($mobileNo, $message) {
        $data = array(
            'customer_id' => $this->customerId,
            'api_key'     => $this->apiKey,
            'message'     => $message,
            'mobile_no'   => $mobileNo
        );

        $curl = curl_init($this->apiUrl);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            $error = curl_error($curl);
            curl_close($curl);
            return "cURL Error: " . $error;
        }

        curl_close($curl);
        return $response;
    }
    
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
}
?>
