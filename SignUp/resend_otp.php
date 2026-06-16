<?php
session_start();
require 'mailer.php';  // Include mailer.php

// Generate a new OTP
$otp = rand(100000, 999999);
$_SESSION['email_otp'] = $otp;
$email = $_SESSION['email'] ?? '';

// Send OTP email
if ($email) {
    $subject = "Your OTP Code";
    $body = "Your OTP code is <b>$otp</b>. It is valid for 10 minutes.";
    
    if (sendEmail($email, $subject, $body)) {
        echo "✅ OTP Sent Successfully!";
    } else {
        echo "❌ Failed to send OTP. Please try again.";
    }
} else {
    echo "❌ No email found in session!";
}
?>
