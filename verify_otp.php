<?php
session_start();

$userOtp = $_POST['otp'];

if(isset($_SESSION['otp']) && $_SESSION['otp'] == $userOtp){
  echo "Login Success ✅";
  unset($_SESSION['otp']);
}else{
  echo "Invalid OTP ❌";
}
?>
