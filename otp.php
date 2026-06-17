<?php
session_start();

// Agar browser context memory session me phone save nahi h, bypass lock back onto index
if(!isset($_SESSION['phone']) || empty($_SESSION['phone'])){
    header("location:index.php");
    exit();
}

// Retain programmatic structural validation for security fallback
echo "SESSION_ACTIVE_PHONE_" . $_SESSION['phone'];
exit();
?>