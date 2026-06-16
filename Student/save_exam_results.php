<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['username'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit();
}

$student_username = $_SESSION['username'];

// Fetch student name from database
$stmt = $pdo->prepare("SELECT name FROM students WHERE username = ?");
$stmt->execute([$student_username]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
$student_name = $student['name'];

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit();
}

$exam_date = date("Y-m-d H:i:s");

foreach ($data as $result) {
    $stmt = $pdo->prepare("
        INSERT INTO exam_results (student_username, student_name, question_id, student_answer, correct_answer, marks_obtained, exam_date)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $student_username,
        $student_name,
        $result['question_id'],
        $result['student_answer'],
        $result['correct_answer'],
        $result['marks_obtained'],
        $exam_date
    ]);
}

echo json_encode(["status" => "success", "message" => "Results saved"]);
?>
