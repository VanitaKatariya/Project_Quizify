<?php
session_start();
include '../config/db_connect.php';

// Redirect to login if session is not set
if (!isset($_SESSION['username'])) {
    header("Location: admin_Login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch admin details
$sql = "SELECT id, username, first_name, last_name, email, contact_number FROM admin WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($admin_id, $username, $first_name, $last_name, $email, $contact_number);
$stmt->fetch();
$stmt->close();

// Handle form submission (Update Admin Info)
$message = ""; // Initialize message variable
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $new_username = htmlspecialchars($_POST['username']);
    $new_first_name = htmlspecialchars($_POST['first_name']);
    $new_last_name = htmlspecialchars($_POST['last_name']);
    $new_email = htmlspecialchars($_POST['email']);
    $new_contact = htmlspecialchars($_POST['contact_number']);

    // Update admin details
    $update_sql = "UPDATE admin SET username=?, first_name=?, last_name=?, email=?, contact_number=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssssi", $new_username, $new_first_name, $new_last_name, $new_email, $new_contact, $admin_id);

    if ($update_stmt->execute()) {
        $message = "Profile updated successfully!";
        // Refresh to show updated data
        header("Refresh: 1");
    } else {
        $message = "Error updating profile!";
    }

    $update_stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Admin Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        /* .sidebar {
            width: 300px;
            background: #2C3E50;
            color: white;
            padding: 20px;
        } */

        /* .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        } */

        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #ECF0F1;
        }

        .form-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-container label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-container button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #E7A811;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }

        /* .form-container button:hover {
            background: #2980B9;
        } */

        .message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }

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
    <!-- Sidebar -->
    <div class="sidebar">
        <?php include 'SidePanel.php'; ?>
    </div>

    <!-- Content Section -->
    <div class="content">
        <div class="form-container">
            <h2>Edit Admin Profile</h2>

            <?php if (!empty($message)) { echo "<p class='message'>$message</p>"; } ?>

            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>

                <label>First Name:</label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($first_name) ?>" required>

                <label>Last Name:</label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($last_name) ?>" required>

                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

                <label>Contact Number:</label>
                <input type="text" name="contact_number" value="<?= htmlspecialchars($contact_number) ?>" required>

                <button type="submit" name="update">Update Profile</button>
            </form>

            <a href="Main_Dashboard.php" class="back-link">Back to Dashboard</a>
             
            <a href="new_admin.php" class="back-link" class="btn btn-success">Add New Admin</a>

        </div>

        
    </div>
</div>

</body>
</html>
