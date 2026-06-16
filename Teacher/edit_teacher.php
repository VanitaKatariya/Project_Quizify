<?php 
session_start();
include '../config/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['teacher_id'])) {
    echo "Error: User not logged in.";
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

// Fetch teacher data
$query = $conn->prepare("SELECT username, email, name, mobile, address, profile_image FROM teachers WHERE id = ?");
$query->bind_param("i", $teacher_id);
$query->execute();
$query->bind_result($username, $email, $name, $mobile, $address, $profile_image);
$query->fetch();
$query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teacher Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: rgb(250, 253, 255);
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background-color: #000479;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            margin-left: 250px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Aligns form to the top */
            height: 100vh;
        }

        .container {
            width: 400px;
            text-align: center;
            padding: 20px;
            background-color: #000479;
            border-radius: 10px;
            color: white;
        }

        .labelOfSetting {
            font-size: 25px;
            margin-bottom: 20px;
        }

        .textFields input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid grey;
            background-color: #202d38;
            color: white;
            border-radius: 5px;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            cursor: pointer;
            object-fit: cover;
            border: 3px solid #2d9cdb;
            margin-bottom: 15px;
        }

        .updateBtn {
            background-color: #E7A811;
            padding: 10px;
            color: white;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            border: none;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <?php include 'SidePanel.php'; ?>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <div class="container">
            <h2 class="labelOfSetting">Edit Profile</h2>
            
            <form id="editTeacherForm" action="update_teacher.php" method="POST" enctype="multipart/form-data">
                <!-- Profile Image -->
                <img src="uploads/<?= !empty($profile_image) ? htmlspecialchars($profile_image) : 'default.png' ?>" 
     id="profilePic" class="profile-img" 
     onclick="document.getElementById('profileInput').click();">

                <input type="file" id="profileInput" name="profile_image" accept="image/*" style="display: none;" onchange="previewImage(event)">

                <!-- User Details -->
                <div class="textFields">
                    <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" placeholder="Username" required>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Email" required>
                    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Full Name" required>
                    <input type="text" name="mobile" value="<?= htmlspecialchars($mobile) ?>" placeholder="Mobile Number" required>
                    <input type="text" name="address" value="<?= htmlspecialchars($address) ?>" placeholder="Address" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="updateBtn">Update Profile</button>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('profilePic').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

</body>
</html>
