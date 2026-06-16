<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';


include '../config/db_connect.php';



if (!isset($_SESSION['username'])) {
    header("Location: admin_Login.php"); // Redirect if not logged in
    exit;
}

$username = $_SESSION['username'];

if (isset($_POST['reset'])) {
    $email = $_POST['email'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<span style='color: red;'>❌ Invalid email format!</span>";
    } else {
        // Check if the email exists in the database
        $sql = "SELECT id FROM admin WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['email_otp'] = $otp;
            $_SESSION['otp_email'] = $email;

            // Send OTP via Email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'hp12computer12@gmail.com';
                $mail->Password = 'zxjjnqmeughayome';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('hp12computer12@gmail.com', 'Project_Quizify');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset OTP';
                $mail->Body = "Your OTP for password reset is <b>$otp</b>. It is valid for 10 minutes.";

                if ($mail->send()) {
                    header("Location: otp_verification.php"); // Redirect to OTP verification page
                    exit();
                } else {
                    $message = "<span style='color: red;'>❌ Failed to send OTP. Try again!</span>";
                }
            } catch (Exception $e) {
                $message = "<span style='color: red;'>❌ Error: " . $mail->ErrorInfo . "</span>";
            }
        } else {
            $message = "<span style='color: red;'>❌ No account found with this email.</span>";
        }
    }
}
?>

<html>
<head><title>Forgot Password</title></head>

<style>
   body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 100vh;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0 10%;
}

.sidebar {
    width: px;
   
    background-color: #000479;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    position: fixed;
    left: 0;
    top: 0;
}

.container {
    background: #000479;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    /* text-align: center; */
    width: 350px;
    margin-left: 400px;
}

h2 {
    margin-bottom: 15px;
    color: white;
}

form {
    display: flex;
    flex-direction: column;
}

p {
    margin-bottom: 5px;
    font-size: 14px;
    color: white;
}

input[type="email"] {
    width: 100%;
    padding: 12px;
    border: 2px solid #007bff;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 16px;
    outline: none;
    transition: 0.3s;
}

input[type="email"]:focus {
    border-color: #0056b3;
    box-shadow: 0 0 5px rgba(0, 91, 187, 0.5);
}

.buttonok {
    background: #E7A811;  
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
}


.profile_Img {
    display: flex;
    justify-content: flex-end;  /* Aligning the profile image to the right */
    align-items: center;
}

.profile_Img img {
    width: 35px;
    height: 35px;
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

<body>

<div class="Container">
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>
        <div class="profile-container">
    <button class="profile_Img" onclick="redirectToEditAdmin()">
        <img src="../Images/ProfileImage.png" alt="Profile Image">
    </button>

<script>
function redirectToEditAdmin() {
    window.location.href = "edit_admin.php"; // edit_admin.php  Redirect to admin edit page
}
</script>
    

    <button class="DownAero" onclick="toggleProfileMenu()">
        <img src="../Images/DownAero.png" alt="Down Arrow">
    </button>
</div>

<!-- Admin Profile Dropdown Menu -->
<div id="profileMenu" class="profile-menu">
    <div class="admin-info">
        <!-- <img src="../Images/ProfileImage.png" alt="Admin Image" class="admin-image"> -->
        <p class="admin-name">👤 <?php echo  isset($_SESSION ['username']) ? $_SESSION['username'] : 'Admin Name'; ?></p>
        
    </div>
    <button class="logout-button" onclick="window.location.href='logout.php'"> 🚪 Logout</button>
</div>

       
    <h2>Forgot Password</h2>
    <form method="POST">
        <p>Enter your email:</p>
        <input type="email" name="email" required>
        <button class ="buttonok" type="submit" name="reset">Send OTP</button>
    </form>
    <?php if (isset($message)) echo $message; ?>
</body>
</html>


<script>
        function toggleProfileMenu() {
            var profileMenu = document.getElementById('profileMenu');
            if (profileMenu.style.display === "none") {
                profileMenu.style.display = "block";
            } else {
                profileMenu.style.display = "none";
            }
        }
    </script>