<?php
include '../config/db_connect.php';

if (isset($_GET['subject'])) {
    $subject = $_GET['subject'];

    // Fetch question distribution from selected_papers
    $stmt = $pdo->prepare("SELECT * FROM selected_papers WHERE subject = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$subject]);
    $paper = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$paper) {
        die("<h3>No selected paper found for this subject.</h3>");
    }

    $mcq_count = (int)$paper['mcq_count'];
    $fill_count = (int)$paper['fill_count'];
    $truefalse_count = (int)$paper['truefalse_count'];
    $total_marks = (int)$paper['total_marks'];

    // Fetch Questions
    $mcqQuestions = [];
    $fillBlankQuestions = [];
    $trueFalseQuestions = [];

    if ($mcq_count > 0) {
        $stmt = $pdo->prepare("SELECT question_text, option_a, option_b, option_c, option_d FROM questions WHERE subject = ? AND question_type = 'MCQ' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$subject, $mcq_count]);
        $mcqQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($fill_count > 0) {
        $stmt = $pdo->prepare("SELECT question_text FROM questions WHERE subject = ? AND question_type = 'Fill in the Blanks' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$subject, $fill_count]);
        $fillBlankQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($truefalse_count > 0) {
        $stmt = $pdo->prepare("SELECT question_text FROM questions WHERE subject = ? AND question_type = 'True/False' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$subject, $truefalse_count]);
        $trueFalseQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview - Question Paper</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { width: 80%; margin: auto; }
        .title { text-align: center; font-size: 22px; font-weight: bold; margin-bottom: 10px; }
        .sub-title { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .info { display: flex; justify-content: space-between; font-size: 16px; font-weight: bold; }
        .section { font-size: 18px; font-weight: bold; margin-top: 20px; border-bottom: 2px solid #000; padding-bottom: 5px; }
        .question { font-size: 16px; margin-top: 10px; }
        .options { margin-left: 20px; font-size: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="title">Vanita Vishram Women's University</div>
    <div class="sub-title">Question Paper - <?php echo htmlspecialchars($subject); ?></div>

    <div class="info">
        <span>Date: <?php echo date('d/m/Y'); ?></span>
        <span>Total Marks: <?php echo $total_marks; ?></span>
    </div>

    <!-- MCQs Section -->
    <?php if (!empty($mcqQuestions)): ?>
        <div class="section">Section 1: Multiple Choice Questions (MCQs)</div>
        <?php foreach ($mcqQuestions as $index => $question): ?>
            <div class="question"><?php echo ($index + 1) . ". " . $question['question_text']; ?></div>
            <div class="options">
                A) <?php echo $question['option_a']; ?><br>
                B) <?php echo $question['option_b']; ?><br>
                C) <?php echo $question['option_c']; ?><br>
                D) <?php echo $question['option_d']; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Fill in the Blanks Section -->
    <?php if (!empty($fillBlankQuestions)): ?>
        <div class="section">Section 2: Fill in the Blanks</div>
        <?php foreach ($fillBlankQuestions as $index => $question): ?>
            <div class="question"><?php echo ($index + 1 + count($mcqQuestions)) . ". " . $question['question_text']; ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- True/False Section -->
    <?php if (!empty($trueFalseQuestions)): ?>
        <div class="section">Section 3: True/False</div>
        <?php foreach ($trueFalseQuestions as $index => $question): ?>
            <div class="question"><?php echo ($index + 1 + count($mcqQuestions) + count($fillBlankQuestions)) . ". " . $question['question_text']; ?></div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
