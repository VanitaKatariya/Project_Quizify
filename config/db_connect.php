<?php
$servername = "localhost"; // XAMPP default host
$username = "root";        // Default XAMPP MySQL username
$password = "";            // Default XAMPP MySQL password (empty)
$database = "quizify";     // Change this to your database name

// ✅ MySQLi Connection
$conn = new mysqli($servername, $username, $password, $database);

// Check MySQLi connection
if ($conn->connect_error) {
    die("❌ MySQLi Connection failed: " . $conn->connect_error);
}

// Set charset for MySQLi to avoid encoding issues
$conn->set_charset("utf8");

// ✅ PDO Connection
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("❌ PDO Connection failed: " . $e->getMessage());
}
?>
