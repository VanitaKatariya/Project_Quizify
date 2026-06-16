<?php
include '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check which button was clicked
    if (isset($_POST['submit_mcq'])) {
        handleMCQSubmission($pdo);
    } elseif (isset($_POST['submit_file'])) {
        handleFileSubmission();
    } elseif (isset($_POST['submit_tf_blank'])) {
        handleTFBlankSubmission($pdo);
    }
}

// Function to handle MCQ Submission
function handleMCQSubmission($pdo) {
    if (!isset($_POST['answer']) || empty($_POST['answer'])) {
        die("No answers selected!");
    }

    $answers = $_POST['answer'];
    $score = 0;

    foreach ($answers as $question_id => $selected_option) {
        $stmt = $pdo->prepare("SELECT correct_option FROM mcq_questions WHERE id = ?");
        $stmt->execute([$question_id]);
        $correct = $stmt->fetchColumn();

        if ($correct == $selected_option) {
            $score++;
        }
    }

    echo "<h2>Your MCQ Score: $score</h2>";
}

// Function to handle File Upload Submission
function handleFileSubmission() {
    if (!isset($_FILES['upload_file']) || $_FILES['upload_file']['error'] != 0) {
        die("Error in file upload.");
    }

    $uploadDir = "uploads/";
    $fileName = basename($_FILES['upload_file']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['upload_file']['tmp_name'], $targetFile)) {
        echo "<h2>File uploaded successfully!</h2>";
    } else {
        echo "<h2>File upload failed!</h2>";
    }
}

// Function to handle True/False & Blank Submission
function handleTFBlankSubmission($pdo) {
    if (!isset($_POST['tf_answers']) || empty($_POST['tf_answers'])) {
        die("No answers provided!");
    }

    $tf_answers = $_POST['tf_answers'];
    $score = 0;

    foreach ($tf_answers as $question_id => $user_answer) {
        $stmt = $pdo->prepare("SELECT correct_option FROM questions WHERE id = ?");
        $stmt->execute([$question_id]);
        $correct = $stmt->fetchColumn();

        if (strtolower(trim($correct)) == strtolower(trim($user_answer))) {
            $score++;
        }
    }

    echo "<h2>Your True/False & Blank Score: $score</h2>";
}
?>
