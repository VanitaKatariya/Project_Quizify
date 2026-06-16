<?php
include '../config/db_connect.php';

$marks = isset($_GET['marks']) ? (int)$_GET['marks'] : 10; // Default marks value is 10 if not specified

// Fetch random True/False questions
$stmt = $pdo->prepare("SELECT * FROM true_false_questions WHERE marks = ? ORDER BY RAND() LIMIT 10");
$stmt->execute([$marks]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>True/False Exam</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">True/False Exam</h1>
        <form action="sumite_true_false.php" method="POST">
            <?php foreach ($questions as $question): ?>
                <div class="mb-3">
                    <h5><?php echo htmlspecialchars($question['question_text']); ?></h5>
                    <input type="radio" name="answer[<?php echo $question['id']; ?>]" value="True" required> True<br>
                    <input type="radio" name="answer[<?php echo $question['id']; ?>]" value="False" required> False<br>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-success">Submit Exam</button>
        </form>
    </div>
</body>
</html>
