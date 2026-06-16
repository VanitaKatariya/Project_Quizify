<?php
session_start();

// Assuming session data is set after signup
$full_name = $_SESSION["full_name"] ?? "User";
$email = $_SESSION["email"] ?? "your@email.com";
$otp_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp_code'])) {
    $entered_otp = trim($_POST['otp_code']);

    if (isset($_SESSION['email_otp']) && $entered_otp == $_SESSION['email_otp']) {
        // OTP verified successfully
        unset($_SESSION['email_otp']); // Remove OTP after successful verification
        unset($_SESSION['otp_email']); // Remove email session
        
        // Redirect to the next page (e.g., Login.php)
        header("Location: ../Login/Login.php");
        exit();
    } else {
        $otp_error = "❌ Invalid OTP. Please try again!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Phone Verification</title>
    <style>
        body {
            background-color: #2e2e2e;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .SignUpForm_Verification {
            background-color: #2c3f4f;
            max-width: 350px;
            padding: 40px;
            border-radius: 8px;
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
            color: #2d9cdb;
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
            background-color: #2D9CDB;
            border: none;
            color: white;
            margin-top: 25px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <div class="SignUpForm_Verification">
        <form class="Form" action="gmail_Verification.php" method="POST" onsubmit="return validateOTP()">
            <div class="Container">
                <button class="btn_Previous"><a href="SignUp.php" class="btn_Previous">&lt;</a></button>
                <h2 class="Heading">Email Verification</h2>
            </div>
            <div class="MessageForCode">
                <p>Please enter the 6-digit code sent to your:</p>
                <p>Email: <b><?php echo htmlspecialchars($email); ?></b></p>
                <p>Full Name: <b><?php echo htmlspecialchars($full_name); ?></b></p>
                <p>The code is valid for the next 10 minutes.</p>
            </div>
            <?php if (!empty($otp_error)) { ?>
                <p class="error-message"><?php echo $otp_error; ?></p>
            <?php } ?>
            <div class="InputFeilds">
            <input type="text" name="otp_code" class="InputBox" id="otp_code" placeholder="Enter Code Here"  required maxlength="6" pattern="[0-9]{6}" oninput="validateInput(this)">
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
