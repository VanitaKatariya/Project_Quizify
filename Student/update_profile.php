<?php
session_start();
include '../config/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['student_id'])) {
    echo "Error: User not logged in.";
    exit();
}

$student_id = $_SESSION['student_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $admission_date = $_POST['admission_date'];

    // Handle profile image upload
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "uploads/";
        $profile_image = basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . $profile_image;
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
        
        // Update with profile image
        $query = $conn->prepare("UPDATE students SET username=?, email=?, name=?, mobile=?, address=?, admission_date=?, profile_image=? WHERE id=?");
        $query->bind_param("sssssssi", $username, $email, $name, $mobile, $address, $admission_date, $profile_image, $student_id);
    } else {
        // Update without changing profile image
        $query = $conn->prepare("UPDATE students SET username=?, email=?, name=?, mobile=?, address=?, admission_date=? WHERE id=?");
        $query->bind_param("ssssssi", $username, $email, $name, $mobile, $address, $admission_date, $student_id);
    }

    if ($query->execute()) {
        echo "<script>alert('Profile Updated Successfully!'); window.location.href = 'SettingPage.php';</script>";
    } else {
        echo "<script>alert('Error updating profile!');</script>";
    }
    
    $query->close();
    $conn->close();
}
?>
