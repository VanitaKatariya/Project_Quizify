<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

session_start();

header("Location: Create_Username.php");
exit();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];
    
    // Generate 6-digit OTP
    $otp = rand(100000, 999999);
    $_SESSION['email_otp'] = $otp;
    $_SESSION['otp_email'] = $email;
    
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'hp12computer12@gmail.com'; // Your email
        $mail->Password = 'zxjjnqmeughayome';  // Your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('hp12computer12@gmail.com', 'Project_Quizify');
        $mail->addAddress($email);
        
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body = "Your OTP code is <b>$otp</b>. It is valid for 10 minutes.";
        
        if ($mail->send()) {
            $_SESSION['otp_sent'] = true;
            header("Location: gmail_Verification.php"); // Redirect to OTP verification page
            exit();
        } else {
            echo "Failed to send OTP. Please try again.";
        }
    } catch (Exception $e) {
        echo "Error sending OTP: {$mail->ErrorInfo}";
    }
}
?>

<html>
<head>
    <title>SignUp Page</title>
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
            <div class="password_container">
                        <input type="Password" class="InputBox" placeholder="Select a Password" />
                        <img src="../Images/Disable_Eye.png" alt="Show Password" class="img_EnableEye" onclick="togglePassword()">
                    </div>
                    <p class="Forgot"><a href="../Password/Reset_Password.php" class="Forgot">Forgot Password?</a>
                    </p>
                <button type="submit" class="btn_SignUp">SEND OTP</button>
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
    </script>
</body>

</html>
