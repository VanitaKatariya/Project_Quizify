<?php
include '../config/db_connect.php';

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $query = "SELECT * FROM teachers WHERE username='$username'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo "taken"; // Username already exists
    } else {
        echo "available"; // Username is available
    }
}

$conn->close();
?>
