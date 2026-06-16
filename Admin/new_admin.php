<?php
session_start();
include '../config/db_connect.php';

// Redirect to login if session is not set
if (!isset($_SESSION['username'])) {
    header("Location: admin_Login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch current admin details
$sql = "SELECT id, username, first_name, last_name, email, contact_number FROM admin WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($admin_id, $username, $first_name, $last_name, $email, $contact_number);
$stmt->fetch();
$stmt->close();

$message = "";

// Handle form submission (Add New Admin)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_admin'])) {
    $new_username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $contact_number = htmlspecialchars($_POST['contact_number']);
    $role = htmlspecialchars($_POST['role']);
    $created_at = date('Y-m-d H:i:s');

    // Insert into database
    $insert_sql = "INSERT INTO admin (username, password, first_name, last_name, email, contact_number, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("ssssssss", $new_username, $password, $first_name, $last_name, $email, $contact_number, $role, $created_at);
    
    if ($insert_stmt->execute()) {
        $message = "New admin added successfully!";
    } else {
        $message = "Error adding new admin!";
    }
    
    $insert_stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        .container { display: flex; height: 100vh; }
        /* .sidebar { width: 250px; height: 100vh; background: #2C3E50; color: white; padding: 20px; } */
        .content { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; background: #ECF0F1; }
        .form-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); width: 400px; }
        .form-container h2 { text-align: center; margin-bottom: 20px; }
        .form-container label { font-weight: bold; display: block; margin-top: 10px; }
        .form-container input, .form-container select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
        .form-container button { width: 100%; padding: 10px; margin-top: 15px; background-color: #E7A811;; color: white; border: none; cursor: pointer; border-radius: 5px; font-size: 16px; }
        /* .form-container button:hover { background: #2980B9; } */
        .message { text-align: center; color: green; font-weight: bold; margin-bottom: 10px; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #2980B9;
            font-weight: bold;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="sidebar">
        <?php include 'SidePanel.php'; ?>
    </div>
    <div class="content">
        <div class="form-container">
            <h2>Add New Admin</h2>
            <?php if (!empty($message)) { echo "<p class='message'>$message</p>"; } ?>
            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" required>

                <label>Password:</label>
                <input type="password" name="password" required>

                <label>First Name:</label>
                <input type="text" name="first_name" required>

                <label>Last Name:</label>
                <input type="text" name="last_name" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Contact Number:</label>
                <input type="text" name="contact_number" required>

                <label>Role:</label>
                <select name="role" required>
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                </select>

                <button type="submit" name="add_admin">Add Admin</button>

                <a href="Main_Dashboard.php" class="back-link">Back to Dashboard</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
