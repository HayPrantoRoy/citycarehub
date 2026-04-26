 <?php
 

       $url = 'https://www.24bulksmsbd.com/api/smsSendApi';
$data = array(
	'customer_id' =>1467,
	'api_key' =>'5b088a562d05af032f10bc791a500edb1f25dca39d8cc',
	'message' =>'Hello',	
	'mobile_no' => '01745830123'
);

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);     
$output = curl_exec($curl);
curl_close($curl);
echo $output;
        
        ?>