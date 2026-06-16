<?php
session_start();
include '../config/db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Fetch user from database securely
        $stmt = $conn->prepare("SELECT id, username, password FROM students WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $db_username, $db_password);
            $stmt->fetch();

            // Verify hashed password
            if (password_verify($password, $db_password)) {
                session_regenerate_id(true); // Prevent session fixation
                $_SESSION['student_id'] = $id;
                $_SESSION['username'] = $db_username;
                header("Location: Main_Dashboard.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that username.";
        }
        $stmt->close();
    } else {
        $error = "Please enter both username and password.";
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
                        <label class="lbl">Admin</label>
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
                        <label class="lbl" style="text-decoration: underline; text-decoration-thickness: 3px;">Student</label>
                        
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
                        <p class="option"><a href="student_signup.php" class="option">Sign Up</a></p>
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
                <div>
                    <label class="lblUsername">Username</label>
                    <input type="text" name="username" class="InputBox inputMargin" placeholder="Enter Username" required />
                </div>
                <div>
                <label class="lblUsername">Password</label>
                <div class="password_container">
    <input type="password" name="password" class="InputBox inputMargin" placeholder="Enter Password" required id="password">
    <img src="../Images/Disable_Eye.png" alt="Toggle Visibility" class="img_EnableEye" id="toggleEye" onclick="togglePassword()">
</div>

                <?php if ($error) { echo "<p class='error'>$error</p>"; } ?>
            </div>
            <div class="SignUpButton">
                <button type="submit" class="btn_Login">LOGIN</button>
            </div>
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