<?php
include '../config/db_connect.php';

// Set the default marks value, which can be overridden via GET request
$marks = isset($_GET['marks']) ? (int)$_GET['marks'] : 10;

// Fetch random Fill in the Blank questions with the given marks
$stmt = $pdo->prepare("SELECT * FROM fill_blank_questions WHERE marks = ? ORDER BY RAND() LIMIT 10");
$stmt->execute([$marks]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Debugging: Check if questions are fetched
if (empty($questions)) {
    echo "❌ No questions found for the given marks.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fill in the Blank Exam</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Fill in the Blank Exam</h1>
        <form action="submit_exam_fil.php" method="POST">
            <?php foreach ($questions as $question): ?>
                <div class="mb-3">
                    <h5><?php echo htmlspecialchars($question['question_text']); ?></h5>
                    <input type="text" name="answer[<?php echo $question['id']; ?>]" class="form-control" required>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-success">Submit Exam</button>
        </form>
    </div>
</body>
</html>
