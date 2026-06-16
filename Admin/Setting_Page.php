<?php
session_start();
include '../config/db_connect.php'; // Ensure correct database connection

// Check if the admin is logged in
if (!isset($_SESSION['username'])) {  
    header("Location: admin_Login.php");  
    exit();
}

$username = $_SESSION['username'];  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = trim($_POST['old_password']);

    // Fetch the stored password from the database
    $sql = "SELECT password FROM admin WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        if (password_verify($old_password, $admin['password'])) {
            $_SESSION['password_verified'] = true; // Set session flag for password verification
            header("Location: SetANewPassword.php");
            exit();
        } else {
            $message = "❌ Old password is incorrect!";
        }
    } else {
        $message = "❌ Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .Container {
            display: flex;
            height: 100vh;
            
        }

        .Content {
            width: 100%;
            padding: 100px;
            margin-top:150px;   
           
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
            width: 35px;
            height: 35px;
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

        .setting_div {
            max-width: 400px;
            margin: auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            background: #000479;
        }

        .changePass {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .txtPass {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .forgot {
            display: block;
            text-decoration: none;
            color: #c6c6c6;
            margin-top: 12px;
        }

        .btn_Submit {
            width: 100%;
            margin-top: 14px;
            padding: 12px;
            color: white;
            background-color: #E7A811;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn_Submit:hover {
            background-color: #d6930a;
        }

        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
        }

        .success {
            color: green;
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="Container">
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>

        <div class="Content">
            <div class="profile-container">
                <button class="profile_Img" onclick="redirectToEditAdmin()">
                    <img src="../Images/ProfileImage.png" alt="Profile Image">
                </button>
                <button class="DownAero" onclick="toggleProfileMenu()">
                    <img src="../Images/DownAero.png" alt="Down Arrow">
                </button>
            </div>

            <!-- Admin Profile Dropdown Menu -->
            <div id="profileMenu" class="profile-menu">
                <p class="admin-name">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                <button class="logout-button" onclick="window.location.href='logout.php'">🚪 Logout</button>
            </div>

            <div class="setting_div">
                <label style="color: #c6c6c6;" class="changePass">Change Password</label>
                <form method="POST">
                    <input type="password" name="old_password" class="txtPass" placeholder="Enter Your Old Password" required>
                    <br><br>
                    <a href="forgot_password.php" class="forgot">Forgot Password?</a>
                    <br>
                    <button type="submit" class="btn_Submit">Submit</button>
                </form>

                <?php if (isset($message)) { echo "<p class='" . ($message == "❌ Old password is incorrect!" ? "error" : "success") . "'>$message</p>"; } ?>
            </div>
        </div>
    </div>
</body>

<script>
    function toggleProfileMenu() {
        var profileMenu = document.getElementById('profileMenu');
        profileMenu.style.display = profileMenu.style.display === "none" || profileMenu.style.display === "" ? "block" : "none";
    }

    function redirectToEditAdmin() {
        window.location.href = "edit_admin.php"; // Redirect to admin edit page
    }
</script>

</html>
