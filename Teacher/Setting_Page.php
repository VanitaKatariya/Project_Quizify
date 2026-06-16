<?php
session_start();
include '../config/db_connect.php'; // Ensure correct database connection

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {  
    header("Location: teacher_login.php");  
    exit();
}

// Assign session variable to a local variable
$teacher_id = $_SESSION['teacher_id'];  


if (isset($_POST['submit'])) {
    $old_password = $_POST['old_password'];

    // Fetch the stored password from the database
    $sql = "SELECT password FROM teachers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $teacher_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($stored_password);
    $stmt->fetch();

    // Verify password (assuming password is hashed using password_hash)
    if (password_verify($old_password, $stored_password)) {
        // Redirect to the new password setting page
        $_SESSION['password_verified'] = true; // Set session flag for password verification
        header("Location: SetANewPassword.php");
        exit();
    } else {
        $message = "Old password is incorrect!";
    }

    $stmt->close();
    $conn->close();
}
?>

<html>
<head>
    <title>Setting PAge</title>
    <style>
        .Container {
            display: flex;
            height: 100%;
        }

        .Content {
            align-items: center;
            height: 50px;
            width: 100%;
            display: grid;
            padding: 40px;
        }

        .profile {
            display: flex;
            justify-content: end;
        }

        .profile_Img,
        .DownAero {
            background-color: transparent;
            border: none;
            height: 45px;
            width: 45px;
        }

        .nav {
            margin-top: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn_Add_Teacher {
            color: white;
            background-color: #17c653;
            border: none;
            padding: 15px;
            border-radius: 5px;
        }

        .setting_div {
            padding: 55px;
            /* background: #000479; */
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            margin-top: 20px;
            display: grid;
        }

        .changePass {
            font-size: 20px;
        }

        .oldPass {
            color: #c6c6c6;
            font-size: 12px;
        }

        .txtPass {
            height: 30px;
            width: 250px;
        }

        .forgot {
            text-decoration: none;
            color: #c6c6c6;
            margin-top: 12px;
        }

        .btn_Submit {
            width: 115px;
            margin-top: 14px;
            padding: 9px;
            color: white;
            background:  #E7A811;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }

          /* Dropdown menu */
          .dropdown {
            display: none;
            position: absolute;
            right: 10px;
            top: 60px;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 180px;
            text-align: center;
            z-index: 100;
        }

        .dropdown a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: black;
        }

        .dropdown a:hover {
            background-color: #f1f1f1;
        }

        .dropdown.show {
            display: block;
        }
        .ok{
            color:rgb(3, 3, 3);
        }
    </style>
</head>

<body>
    <div class="Container">
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>
        <div class="Content">
            <div class="profile">
                <a href="edit_teacher.php">
                    <button class="profile_Img">
                        <img class="profile_Img" src="../Images/ProfileImage.png">
                    </button>
                </a>

                <button id="arrowBtn" class="DownAero">
                    <img class="DownAero" src="../Images/DownAero.png" alt="">
                </button>

                <div id="dropdownMenu" class="dropdown">
                    <a href="#">👤 <?php echo htmlspecialchars($username); ?></a> <!-- Fixed username -->
                    <a href="logout.php" class="logout-btn">🚪 Logout</a>
                </div>
            </div>
            <div class="nav">
                <h1 class="lblTeacherlist">Settings</h1>
            </div>
            <div class="setting_div">
                <label class="changePass ok">Change Password</label>
                <form method="POST">
                <p class="oldPass">Enter Your Old Password</p>
                <input type="password" type="textbox" name="old_password" class="txtPass" required>
               <br><br>
               <a href="forgot_password.php" class="forgot">Forgot Password?</a>
               <br>
                <button type="submit" name="submit" class="btn_Submit"> Submit</button>
                </form>
               
            
                <?php if (isset($message)) { echo "<p class='" . ($message == "Old password is correct!" ? "success" : "error") . "'>$message</p>"; } ?>
            </div>
        </div>
    </div>
</body>

</html>


<script>
        document.addEventListener("DOMContentLoaded", function () {
            let arrowBtn = document.getElementById("arrowBtn");
            let dropdownMenu = document.getElementById("dropdownMenu");

            arrowBtn.addEventListener("click", function (event) {
                event.stopPropagation();
                dropdownMenu.classList.toggle("show");
            });

            document.addEventListener("click", function (event) {
                if (!arrowBtn.contains(event.target) && !dropdownMenu.contains(event.target)) {
                    dropdownMenu.classList.remove("show");
                }
            });
        });
    </script>