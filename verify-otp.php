<?php
session_start();

$actual_sent_otp = isset($_SESSION['OTP']) ? $_SESSION['OTP'] : '';
$entered_otp = isset($_POST['otp']) ? trim($_POST['otp']) : '';
$phone = isset($_SESSION['phone']) ? $_SESSION['phone'] : '';

if(!empty($actual_sent_otp) && !empty($entered_otp) && ($actual_sent_otp == $entered_otp)){
    // OTP Validation pass! User session confirm and globally activate status
    $_SESSION['verified_auth_user'] = true;
    echo "VERIFIED_SUCCESS";
} else {
    // Return flag text which index.php intercepts dynamically to show beautiful red toast alert
    echo "Incorrect OTP Entered";
}
exit();
?>