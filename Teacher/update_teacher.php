<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['teacher_id'])) {
    echo "Error: User not logged in.";
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$username = $_POST['username'];
$email = $_POST['email'];
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$address = $_POST['address'];
$upload_dir = "uploads/"; // Folder to store images

// Check if an image is uploaded
if (!empty($_FILES['profile_image']['name'])) {
    $image_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
    $target_file = $upload_dir . $image_name;

    // Move file to uploads folder
    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        // Update with new profile image
        $query = $conn->prepare("UPDATE teachers SET username=?, email=?, name=?, mobile=?, address=?, profile_image=? WHERE id=?");
        $query->bind_param("ssssssi", $username, $email, $name, $mobile, $address, $image_name, $teacher_id);
    } else {
        echo "Error uploading image.";
        exit();
    }
} else {
    // Update without changing the profile image
    $query = $conn->prepare("UPDATE teachers SET username=?, email=?, name=?, mobile=?, address=? WHERE id=?");
    $query->bind_param("sssssi", $username, $email, $name, $mobile, $address, $teacher_id);
}

if ($query->execute()) {
    header("Location: Main_Dashboard.php?success=1");
    exit();
} else {
    echo "Error updating profile.";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Teacher Profile</title>
</head>
<body>
    <h2>Update Profile</h2>
    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br>

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required><br>

        <label>Mobile:</label>
        <input type="text" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required><br>

        <label>Address:</label>
        <input type="text" name="address" value="<?php echo htmlspecialchars($address); ?>" required><br>

        <label>Join Date:</label>
        <input type="date" name="join_date" value="<?php echo htmlspecialchars($join_date); ?>" required><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
