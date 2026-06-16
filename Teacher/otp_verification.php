<?php
session_start();
include '../config/db_connect.php'; // Database connection


if (!isset($_SESSION['username'])) {
    header("Location: admin_Login.php"); // Redirect if not logged in
    exit;
}

$username = $_SESSION['username'];

// Initialize error message
$otp_error = "";

// Retrieve session variables
$email = isset($_SESSION['signup_email']) ? $_SESSION['signup_email'] : "";
$password = isset($_SESSION['signup_password']) ? $_SESSION['signup_password'] : "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp_code'])) {
    $entered_otp = trim($_POST['otp_code']);

    if (isset($_SESSION['email_otp']) && $entered_otp == $_SESSION['email_otp']) {
        // ✅ OTP verified successfully
        unset($_SESSION['email_otp']); // Remove OTP after successful verification

        // Redirect to set a new password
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
    <link rel="stylesheet" href="../styles.css"> <!-- External CSS file -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background: #f4f4f4;
        }

        /* Sidebar */
        .SideBar {
            width: 250px;
            background: #000479;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100%;
        }

        /* Main content */
        .MainContainer {
            margin-left: 270px;
            padding: 40px;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Verification Form */
        .SignUpForm_Verification {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        .Heading {
            color: #000479;
            margin-bottom: 15px;
        }

        .MessageForCode {
            color: #333;
            margin-bottom: 20px;
        }

        .InputBox {
            width: 100%;
            height: 45px;
            border-radius: 5px;
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
            font-size: 16px;
            margin-top: 10px;
        }

        .btn_verify {
            width: 100%;
            height: 45px;
            border-radius: 5px;
            background-color: #E7A811;
            border: none;
            color: white;
            font-size: 16px;
            margin-top: 20px;
            cursor: pointer;
        }

        .error-message {
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }

        /* Profile Menu */
        .profile-container {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile_Img img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
        }

        .profile-menu {
            position: absolute;
            top: 70px;
            right: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            padding: 10px;
            border-radius: 8px;
            width: 200px;
            z-index: 1000;
            display: none;
        }

        .logout-button {
            background: red;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }

        .profile_Img {
    display: flex;
    justify-content: flex-end;  /* Aligning the profile image to the right */
    align-items: center;
}

.profile_Img img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    /* Optional: You can add a margin to separate it from other elements */
    margin-right: 10px;
}


.profile-container {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.profile_Img img, .DownAero img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    cursor: pointer;
}

.profile-menu {
    position: absolute;
    top: 70px; /* Adjusted for proper placement */
    right: 20px;
    background-color: #fff;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    padding: 10px;
    border-radius: 8px;
    width: 200px;
    z-index: 1000;
    display: none;
}

    </style>
</head>
<body>

    <!-- Left Sidebar -->
    <div class="SideBar">
        <?php include 'SidePanel.php'; ?>
    </div>

    <!-- Profile Section -->
    <div class="profile-container">
        <button class="profile_Img" onclick="redirectToEditAdmin()">
            <img src="../Images/ProfileImage.png" alt="Profile Image">
        </button>
        <button class="DownAero" onclick="toggleProfileMenu()">
            <img src="../Images/DownAero.png" alt="Down Arrow">
        </button>
    </div>

    <!-- Profile Dropdown Menu -->
    <div id="profileMenu" class="profile-menu">
        <p class="admin-name">👤 <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin Name'; ?></p>
        <button class="logout-button" onclick="window.location.href='logout.php'">🚪 Logout</button>
    </div>

    <!-- Main Content -->
    <div class="MainContainer">
        <div class="SignUpForm_Verification">
            <form action="" method="POST" onsubmit="return validateOTP()">
                <h2 class="Heading">Email Verification</h2>
                <div class="MessageForCode">
                    <p>Please enter the 6-digit code sent to:</p>
                    <p><strong style="color: red;"><?php echo htmlspecialchars($email); ?></strong></p>
                    <p>The code is valid for the next 10 minutes.</p>
                </div>

                <?php if (!empty($otp_error)) { ?>
                    <p class="error-message"><?php echo $otp_error; ?></p>
                <?php } ?>

                <input type="text" name="otp_code" class="InputBox" id="otp_code" placeholder="Enter Code Here" required maxlength="6" pattern="[0-9]{6}" oninput="validateInput(this)">
                <button type="submit" class="btn_verify">VERIFY</button>
            </form>
        </div>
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

        function redirectToEditAdmin() {
            window.location.href = "edit_teacher.php"; // Redirect to admin edit page
        }

        function toggleProfileMenu() {
            var profileMenu = document.getElementById('profileMenu');
            profileMenu.style.display = (profileMenu.style.display === "none" || profileMenu.style.display === "") ? "block" : "none";
        }
    </script>

</body>
</html>
