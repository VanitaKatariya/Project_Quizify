<?php
session_start();
include '../config/db_connect.php'; // Include your database connection file

if (!isset($_SESSION['signup_email']) || !isset($_SESSION['signup_password'])) {
    header("Location: student_signup.php"); // Redirect if email/password is missing
    exit();
}

$email = $_SESSION['signup_email'];
$password = $_SESSION['signup_password'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp_code'])) {
    $entered_otp = trim($_POST['otp_code']);

    if (isset($_SESSION['email_otp']) && $entered_otp == $_SESSION['email_otp']) {
        // ✅ OTP verified successfully
        unset($_SESSION['email_otp']); // Remove OTP after successful verification

        // Redirect to enter username before inserting into database
        header("Location: Create_std_Username.php");
        exit();
    } else {
        $otp_error = "❌ Invalid OTP. Please try again!";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <style>
           body {
            background-color: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .SignUpForm_Verification {
            background-color: #000479;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 40px;
        }

        .btn_Previous {
            background-color: transparent;
            border: transparent;
            /* height: 35px;
            width: 35px; */
            color: white;
            text-decoration: none;
        }

        .Container {
            display: flex;
            align-items: center;
        }

        .Heading {
            align-items: center;
            display: flex;
            /* margin-left: 15px; */
            color: white;
        }

        .MessageForCode {
            color: white;
        }

        .InputFeilds {
            justify-content: center;
            align-items: center;
            display: grid;
            margin-top: 12px;
        }

        .InputBox {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
        }

        .codeContainer {
            margin-top: 10px;
        }

        .codeNotSend {
            color: white;
        }

        .resendCode {
            color: #E7A811;
            text-decoration: none;
        }

        .VerifyButton {
            align-items: center;
            justify-content: center;
            display: flex;
        }

        .btn_verify {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color:#E7A811;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 25px;
        }
    
    </style>
</head>

<body>
    <div class="SignUpForm_Verification">
        <form class="Form" action="" method="POST" onsubmit="return validateOTP()">
            <div class="Container">
                <button class="btn_Previous"><a href="student_signup.php" class="btn_Previous">&lt;</a></button>
                <h2 class="Heading">Email Verification</h2>
            </div>
            <div class="MessageForCode">
                <p>Please enter the 6-digit code sent to your:</p>
    <p style="color: white;">Complete your registration, <strong style="color: red;"><?php echo htmlspecialchars($email); ?></strong></p>

                <p>The code is valid for the next 10 minutes.</p>
            </div>
            <?php if (!empty($otp_error)) { ?>
                <p class="error-message"><?php echo $otp_error; ?></p>
            <?php } ?>
            <div class="InputFeilds">
                <input type="text" name="otp_code" class="InputBox" id="otp_code" placeholder="Enter Code Here" required maxlength="6" pattern="[0-9]{6}" oninput="validateInput(this)">
            </div>
            <div class="codeContainer">
                <span class="codeNotSend">Did not receive?</span>
                <a href="resend_otp.php" class="resendCode">Resend code</a>
            </div>
            <div class="VerifyButton">
                <button type="submit" class="btn_verify">VERIFY</button>
            </div>
        </form>
    </div>

    <script>
        function validateInput(input) {
            input.value = input.value.replace(/\D/g, '').slice(0, 6); // Allow only numbers & limit to 6 digits
        }

        function validateOTP() {
            var otp = document.getElementById("otp_code").value;
            if (otp.trim() === "" || otp.length !== 6 || isNaN(otp)) {
                alert("Please enter a valid 6-digit OTP.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
