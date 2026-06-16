<?php 
session_start();
include '../config/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['student_id'])) {
    echo "Error: User not logged in.";
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student data
$query = $conn->prepare("SELECT username, email, name, mobile, address, profile_image, admission_date FROM students WHERE id = ?");
$query->bind_param("i", $student_id);
$query->execute();
$query->bind_result($username, $email, $name, $mobile, $address, $profile_image, $admission_date);
$query->fetch();
$query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        .container {
            margin: 70px auto;
            width: 400px;
            text-align: center;
        }
        .labelOfSetting {
            font-size: 25px;
            color: black;
            margin-bottom: 10px;
        }
        .textFields input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid grey;
            color: black;
            border-radius: 5px;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            cursor: pointer;
            object-fit: cover;
            border: 3px solid #2d9cdb;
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
        .date-input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 2px solid grey;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <?php include 'Navbar.php'; ?>

    <div class="container">
        <h2 class="labelOfSetting">Edit Profile</h2>
        
        <form id="editProfileForm" action="update_profile.php" method="POST" enctype="multipart/form-data">

            <!-- Profile Image -->
            <img src="uploads/<?= $profile_image ? $profile_image : 'default.png' ?>" 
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

                <!-- Admission Date (Editable with Date Picker) -->
                <input type="date" name="admission_date" value="<?= htmlspecialchars($admission_date) ?>" id="admissionDate" class="date-input">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="updateBtn">Update Profile</button>

        </form>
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
