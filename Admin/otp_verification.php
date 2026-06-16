<?php
session_start();
include '../config/db_connect.php'; // Include database connection file

// Initialize error message
$otp_error = "";

// Check if session variables are set before accessing them
$email = isset($_SESSION['signup_email']) ? $_SESSION['signup_email'] : "";
$password = isset($_SESSION['signup_password']) ? $_SESSION['signup_password'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp_code'])) {
    $entered_otp = trim($_POST['otp_code']);

    if (isset($_SESSION['email_otp']) && $entered_otp == $_SESSION['email_otp']) {
        // ✅ OTP verified successfully
        unset($_SESSION['email_otp']); // Remove OTP after successful verification

        // Redirect to enter username before inserting into the database
        header("Location: SetANewPassword.php");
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
          .Container {
            display: flex;
            height: 100%;
        }

        .Content {
            align-items: center;
            width: 100%;
            display: grid;
            padding: 100px;
        }

        .profile {
            display: flex;
            justify-content: end;
        }

        .profile_Img, .DownAero {
            background-color: transparent;
            border: none;
            height: 45px;
            width: 45px;
            margin-top: -350px;
        }


        .SignUpForm_Verification {
            background: #000479;
            max-width: 350px;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            margin-top: -200px;
        }

        .btn_Previous {
            background-color: transparent;
            border: none;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 18px;
        }

        .Container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .Heading {
            color: white;
            text-align: center;
            flex-grow: 1;
        }

        .MessageForCode {
            color: white;
            text-align: center;
            margin-top: 10px;
        }

        .error-message {
            color: red;
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }

        .InputFeilds {
            display: flex;
            justify-content: center;
            margin-top: 12px;
        }

        .InputBox {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            border: none;
            margin-bottom: 7px;
            text-align: center;
            font-size: 16px;
        }

        .codeContainer {
            text-align: center;
            margin-top: 10px;
        }

        .codeNotSend {
            color: white;
        }

        .resendCode {
            background-color:#E7A811;
            text-decoration: none;
            font-weight: bold;
        }

        .VerifyButton {
            display: flex;
            justify-content: center;
        }

        .btn_verify {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color:#E7A811;
            border: none;
            color: white;
            margin-top: 25px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>

<body>
<body>
    <div class="Container">
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>
        <div class="Content">
            <div class="profile">
                <div class="profile_Img">
                    <button class="profile_Img"><img class="profile_Img" src="../Images/ProfileImage.png"></button>
                </div>
                <div class="DownAero">
                    <button class="DownAero"><img class="DownAero" src="../Images/DownAero.png" alt=""></button>
                </div>
            </div>
    <div class="SignUpForm_Verification">
        <form class="Form" action="" method="POST" onsubmit="return validateOTP()">
            <div class="Container">
                <button class="btn_Previous"><a href="forgot_password.php" class="btn_Previous">&lt;</a></button>
                <h2 class="Heading">Email Verification</h2>
            </div>
            <div class="MessageForCode">
                <p>Please enter the 6-digit code sent to your:</p>
                <p style="color: white;">Complete your registration, <strong style="color: red;">
                    <?php echo htmlspecialchars($email); ?></strong></p>
                <p>The code is valid for the next 10 minutes.</p>
            </div>
            <?php if (!empty($otp_error)) { ?>
                <p class="error-message"><?php echo $otp_error; ?></p>
            <?php } ?>
            <div class="InputFeilds">
                <input type="text" name="otp_code" class="InputBox" id="otp_code" placeholder="Enter Code Here" required maxlength="6" pattern="[0-9]{6}" oninput="validateInput(this)">
            </div>
            <!-- <div class="codeContainer">
                <span class="codeNotSend">Did not receive?</span>
                <a href="resend_otp.php" class="resendCode">Resend code</a>
            </div> -->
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
