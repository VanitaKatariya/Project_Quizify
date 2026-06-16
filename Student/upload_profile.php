<?php
session_start();
include '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
    $student_id = $_SESSION['student_id']; // Get logged-in user ID
    $target_dir = "uploads/";

    // Ensure uploads directory exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Generate a unique filename
    $file_name = "profile_" . $student_id . "_" . time() . "." . pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        // Update database
        $stmt = $conn->prepare("UPDATE students SET profile_image = ? WHERE id = ?");
        $stmt->bind_param("si", $file_name, $student_id);
        $stmt->execute();
        $stmt->close();

        // Redirect to the same page
        header("Location: SettingPage.php");
        exit();
    } else {
        echo "Error uploading file.";
    }
}
?>
