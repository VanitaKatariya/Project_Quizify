<?php
session_start();
include '../config/db_connect.php';

// Ensure user is logged in and is a teacher
if (!isset($_SESSION['teacher_id'])) {
    echo "Error: User not logged in.";
    exit();
}

$teacher_id = $_SESSION['teacher_id']; // Get logged-in teacher ID

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {
        // Hash the password before storing it
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // Update the password in the database
        $stmt = $conn->prepare("UPDATE teachers SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashedPassword, $teacher_id);

        if ($stmt->execute()) {
            header("Location: AllDone.php"); // Redirect to success page
            exit();
        } else {
            $error = "Error updating password. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set a New Password</title>
    <style>
        .Container { display: flex; height: 100%; }
        .Content { align-items: center; width: 100%; display: grid; padding: 40px; }
        .main { display: grid; align-items: center; justify-content: center; margin-top: 95px; }
        .setting_div { background-color: #2c3f4f; max-width: 350px; padding: 35px; color: white; border-radius: 8px; }
        .password_container { position: relative; margin-bottom: 10px; }
        .InputBox { width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
        .img_EnableEye { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; width: 25px; }
        .btn_Submit { width: 100%; padding: 10px; background-color: #2d9cdb; border: none; color: white; font-size: 16px; cursor: pointer; margin-top: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="Container">
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>
        <div class="Content">
            <div class="main">
                <div class="setting_div">
                    <form method="POST">
                        <h2>Set A New Password</h2>
                        <p>Thank you for confirming ownership. Set a password you will remember.</p>
                        <?php if (!empty($error)) { echo "<p style='color: red;'>$error</p>"; } ?>
                        <div class="password_container">
                            <input type="password" name="new_password" class="InputBox" placeholder="New Password" required>
                            <img src="../Images/Disable_Eye.png" alt="Toggle Visibility" class="img_EnableEye" onclick="togglePassword('new_password')">
                        </div>
                        <div class="password_container">
                            <input type="password" name="confirm_password" class="InputBox" placeholder="Confirm Password" required>
                            <img src="../Images/Disable_Eye.png" alt="Toggle Visibility" class="img_EnableEye" onclick="togglePassword('confirm_password')">
                        </div>
                        <button type="submit" class="btn_Submit">SUBMIT</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function togglePassword(id) {
            let input = document.querySelector(`input[name="${id}"]`);
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
