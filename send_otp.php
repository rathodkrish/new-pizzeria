<?php
session_start();

$mobile = $_POST['mobile'];
$otp = rand(1000,9999);

$_SESSION['otp'] = $otp;
$_SESSION['mobile'] = $mobile;

/* Production me yaha SMS API lagegi */
echo "OTP Sent Successfully ✅ (OTP: $otp)";
?>
