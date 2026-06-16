<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

session_start();
include '../config/db_connect.php';

$message = "";



// Check if the user came from create_username.php
if (!isset($_SESSION['signup_username']) || $_SESSION['signup_role'] !== 'student') {
    header("Location: ../SignUp/Create_username.php");
    exit();
}

$username = $_SESSION['signup_username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $_SESSION['signup_email'] = $email;
    $_SESSION['signup_password'] = $password;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<span style='color: red;'>❌ Invalid email format!</span>";
    } elseif (strlen($password) < 6) {
        $message = "<span style='color: red;'>❌ Password must be at least 6 characters!</span>";
    } 
     else {
        // Generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['email_otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['password'] = $password;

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
            $mail->Subject = 'Your OTP Code';
            $mail->Body = "Your OTP code is <b>$otp</b>. It is valid for 10 minutes.";

            if ($mail->send()) {
                header("Location: gmail_Verification.php"); // Redirect to OTP page
                exit();
            } else {
                $message = "<span style='color: red;'>❌ Failed to send OTP. Try again!</span>";
            }
        } catch (Exception $e) {
            $message = "<span style='color: red;'>❌ Error: " . $mail->ErrorInfo . "</span>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Signup</title>
    <style>
        body {
            background-color: #2e2e2e;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: sans-serif;
        }

        .SignUpForm_Email {
            background-color: #2c3f4f;
            max-width: 350px;
            padding: 40px;
            border-radius: 10px;
        }

        .lblPhoneNumber {
            color: white;
            display: block;
            margin-bottom: 5px;
        }

        .InputBox {
            height: 40px;
            width: 100%;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 10px;
        }

        .SignUpButton {
            text-align: center;
        }

        .btn_SignUp {
            height: 40px;
            width: 100%;
            border-radius: 5px;
            background-color: #858d92;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .btn_SignUp:hover {
            background-color: #6c757d;
        }

        body {
            background-color: #2e2e2e;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: sans-serif;
        }

        .SignUpForm_Email {
            background-color: #2c3f4f;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 40px;
        }

        .WhoYouAre {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .imgDiv {
            background-color: white;
            height: 60px;
            width: 60px;
            border-radius: 50%;
            margin-bottom: 7px;
        }

        .img {
            margin: 9px;
            position: absolute;
            height: 42px;
            width: 42px;
        }

        .lbl {
            color: white;
        }

        .OptionsForSIgnUp {
            display: flex;
            gap: 55px;
            align-items: center;
            justify-content: center;
            margin-top: 30px;
        }

        .option {
            margin-bottom: 7px;
            text-align: center;
            color: white;
            color: white;
            text-decoration: none;
        }

        .hrOfHeader {
            width: 120px;
        }

        .InputFeilds {
            justify-content: center;
            align-items: center;
            display: grid;
            margin-top: 12px;
        }

        .lblPhoneNumber {
            color: white;
        }

        .InputBox {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
        }


        .inputMargin {
            margin-top: 7px;
        }

        .password_container {
            display: flex;
            position: relative;
        }

        .img_EnableEye {
            height: 25px;
            width: 25px;
            position: absolute;
            right: 0;
            margin-top: 7px;
            margin-right: 10px;
        }

        .Forgot {
            margin-top: 10px;
            color: white;
            text-decoration: none;
        }

        .SignUpButton,
        .LoginWithGmail {
            align-items: center;
            justify-content: center;
            display: flex;
        }

        .btn_SignUp,
        .btn_gmail {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color: #858d92;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 15px;
        }

        .Selectwho {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .Selectwho.selected {
            background-color: #3a4f62;
            padding: 10px;
            border-radius: 10px;
            transform: scale(1.05);
        }

        .Selectwho:hover {
            background-color: #3a4f62;
            padding: 10px;
            border-radius: 10px;
        }


        .input-group {
            position: relative;
            margin-bottom: 15px;
        }

        .InputBox {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .img_EnableEye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
    </style>
    
</head>
<body>

    <div class="SignUpForm_Email">
        <form method="POST" action="">
        <div class="WhoYouAre">
        <div class="Selectwho" onclick="window.location.href='../Admin/main_dashboard.php' " data-role="admin">
    <div class="imgDiv">
        <img class="img" src="../Images/Admin_Icon.png" alt="">
    </div>
    <label class="lbl">Admin</label>
</div>
                    <div class="Selectwho" onclick="window.location.href='../Teacher/teacher_login.php' " data-role="teacher">
                        <div class="imgDiv">
                            <img class="img" src="../Images/Teacher_Icon.png" alt="">
                        </div>
                        <label class="lbl">Teacher</label>
                    </div>
                    <div class="Selectwho" onclick="window.location.href='../Student/student_login.php' " data-role="student">
                        <div class="imgDiv">
                            <img class="img" src="../Images/Student_Icon.png" alt="">
                        </div>
                        <label class="lbl">Student</label>
                    </div>
                </div>
                <p style="color: white;">Complete your registration, <strong style="color: red;"><?php echo $username; ?></strong></p>
                <div class="OptionsForSIgnUp">
                    <div>
                        <p class="option"><a href="../SignUp/SignUp.php" class="option">Sign Up</a></p>
                        <hr class="hrOfHeader hrEmail">
                        </hr>
                    </div>
                    <div>
                        <p class="option"><a href="../Login/Login.php" class="option">Login</a></p>
                        <hr class="hrOfHeader hrPhoneNUmber">
                        </hr>
                    </div>
                </div>
            <label class="lblPhoneNumber">Email</label>
            <input type="email" class="InputBox" name="email" placeholder="Enter your email" required />
            <div class="input-group">
            <label class="lblPhoneNumber" for="password">Password</label>
            <input type="password" class="InputBox" id="password" name="password" placeholder="Select a Password" required />
            <img src="../Images/Disable_Eye.png" alt="Show Password" class="img_EnableEye" onclick="togglePassword('password', this)">
        </div>
                    <p class="Forgot"><a href="../Password/Reset_Password.php" class="Forgot">Forgot Password?</a>
                    </p>
                    
                    <center>
                <button type="submit" class="btn_SignUp">SEND OTP</button><br>
                <?php echo $message; ?> </center>
            </div>
            
        </form>
    </div>

    <script>
        function selectRole(role) {
            // Remove selected class from all roles
            document.querySelectorAll('.Selectwho').forEach(element => {
                element.classList.remove('selected');
            });
            
            // Add selected class to clicked role
            document.querySelector([data-role="${role}"]).classList.add('selected');
            
            
            // You can store the selected role in a hidden input if needed
            if (!document.getElementById('selectedRole')) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'selectedRole';
                hiddenInput.name = 'role';
                document.querySelector('form').appendChild(hiddenInput);
            }
            document.getElementById('selectedRole').value = role;
        }

        function togglePassword() {
            let passwordField = document.getElementsByName('password')[0];
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
            } else {
                passwordField.type = 'password';
            }
        }

        <script>
        function togglePassword(inputId, eyeIcon) {
            let inputField = document.getElementById(inputId);
            if (inputField.type === "password") {
                inputField.type = "text";
                eyeIcon.src = "../Images/Enable_Eye.png"; // Change to open-eye icon
            } else {
                inputField.type = "password";
                eyeIcon.src = "../Images/Disable_Eye.png"; // Change back to closed-eye icon
            }
        }
    </script>
    </script>
</div>

</body>
</html>