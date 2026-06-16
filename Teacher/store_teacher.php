<?php
if (isset($_POST['otp_button'])) {
    // Get form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password

    // Database Connection
    $conn = new mysqli("localhost", "root", "", "quizify");

    // Check Connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert User Data into `teachers` Table
    $sql = "INSERT INTO teachers (username, email, password) VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Teacher registered successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    // Close Connection
    $conn->close();
}
?>
