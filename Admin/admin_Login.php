<?php
session_start();
include '../config/db_connect.php';

// Ensure default admin exists
$query = "SELECT * FROM admin WHERE username = 'cmd'";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    $username = 'cmd';
    $password = 'cmd';
    $first_name = '';
    $last_name = '';
    $email = 'hadiyaparag12@gmail.com';
    $contact_number = '';

    // Hash the password once and store it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin (username, password, first_name, last_name, email, contact_number, created_at) 
                            VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param('ssssss', $username, $hashed_password, $first_name, $last_name, $email, $contact_number);
    $stmt->execute();
    $stmt->close();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Both fields are required!";
    } else {
        // Fetch user from database
        $stmt = $conn->prepare("SELECT id, password FROM admin WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($admin_id, $hashed_password);
        $stmt->fetch();

        // Check if user exists and verify password
        if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
            // Successful login
            $_SESSION['user_id'] = $admin_id;  
            $_SESSION['username'] = $username;
            $_SESSION['admin_id'] = $admin_id;  

            session_regenerate_id(true);  // Prevent session hijacking

            header("Location: Main_Dashboard.php");  // Redirect to dashboard
            exit;
        } else {
            $error = "Invalid credentials!";
        }

        $stmt->close();
    }
}
?>


<html>
<head>
    <title>Login Page</title>
    <style>
        body {
            background-color: #2e2e2e;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: sans-serif;
        }

        .SignUpForm_Email {
            background-color: #000479;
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

        .lblUsername {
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

        .btn_Login,
        .btn_gmail {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color: #E7A811;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 15px;
        }

        .password_container {
            position: relative;
            display: flex;
            align-items: center;
            width: 270px;
        }

        .img_EnableEye {
            height: 25px;
            width: 25px;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .InputBox {
            height: 40px;
            width: 100%;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
            padding-right: 40px; /* Ensure space for the eye icon */
        }
    </style>
</head>

<body>
    <div>
    <div class="SignUpForm_Email">
            <form class="Form" method="POST">
                
                <div class="WhoYouAre">
                    <div class="Selectwho">
                        <div class="imgDiv">
                            <img class="img" src="../Images/Admin_Icon.png" alt="">
                        </div>
                        <label class="lbl" style="text-decoration: underline; text-decoration-thickness: 3px;">Admin</label>
                    </div>
                    <div class="Selectwho">
                        <div class="imgDiv">
                            <img class="img" src="../Images/Teacher_Icon.png" alt="">
                        </div>
                        <label class="lbl">Teacher</label>
                    </div>
                    <div class="Selectwho">
                        <div class="imgDiv">
                            <img class="img" src="../Images/Student_Icon.png" alt="">
                        </div>
                        <label class="lbl">Student</label>
                    </div>
                </div>

                <style>
                    .hrOfHeade {
    width: 120px;
    border: none;
    border-top: 2px solid transparent; /* Makes the line transparent */
}
      </style>  
                <div class="OptionsForSIgnUp">
                    <div>
                        <p class="option"><a href="#" class="option">Sign Up</a></p>
                        <hr class="hrOfHeade hrEmail">
                        </hr>
                    </div>
                    <div>
                        <p class="option"><a href="#" class="option">Login</a></p>
                        <hr class="hrOfHeader hrPhoneNUmber">
                        </hr>
                    </div>
                </div>
                <div class="InputFeilds">
                    <!-- Username Input -->
                    <label class="lblUsername" for="username">Username:</label>
                    <input type="text" name="username" id="username" class="InputBox" required>

                    <!-- Password Input -->
                    <label class="lblUsername" for="password">Password:</label>
                    <div class="password_container">
                        <input type="password" name="password" id="password" class="InputBox" required>
                        <img src="../Images/Disable_Eye.png" class="img_EnableEye" onclick="togglePassword()" alt="Toggle Password Visibility">
                    </div>

                    <!-- Submit Button -->
                    <input type="submit" value="Login" class="btn_Login">
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            let input = document.getElementById("password");
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
