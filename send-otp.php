<?php
session_start();

// 4 Digit Unique OTP Generate karein
$OTP = rand(1111, 9999);
$_SESSION['OTP'] = $OTP;

// Data Values Structure Prepare karein
$API = "bdc363788b2b48c031bf406cf15aa252"; 
$PHONE = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$_SESSION['phone'] = $PHONE;

if(!empty($PHONE)){
    // Authentic Renflair SMS Gateway API URL Request 
    $URL = "https://sms.renflair.in/V1.php?API=$API&PHONE=$PHONE&OTP=$OTP";

    // Optimized cURL Handshake Loop Call
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $URL);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); 

    $resp = curl_exec($curl);
    curl_close($curl);
    
    // Output returning for client log debugs
    echo "SUCCESS";
} else {
    echo "INVALID_PHONE";
}
exit();
?>