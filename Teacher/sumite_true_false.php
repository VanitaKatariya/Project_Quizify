<?php
include '../config/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $answers = $_POST['answer'];
    $score = 0;
    $wrong_count = 0; // Count of incorrect answers

    echo "<h2>Your Responses:</h2>";

    // Loop through all answers
    foreach ($answers as $question_id => $selected_answer) {
        // Fetch the question and correct option from the database
        $stmt = $pdo->prepare("SELECT question_text, correct_option FROM true_false_questions WHERE id = ?");
        $stmt->execute([$question_id]);
        $question = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($question) {
            $is_correct = ($question['correct_option'] === $selected_answer);
            if ($is_correct) {
                $score++; 
            } else {
                $wrong_count++; // Increase wrong answer count
            }

            // Display question and answers
            echo "<div style='margin-bottom: 10px; padding: 10px; border: 1px solid #ccc;'>";
            echo "<strong>Question:</strong> " . htmlspecialchars($question['question_text']) . "<br>";
            echo "<strong>Your Answer:</strong> " . htmlspecialchars($selected_answer) . "<br>";
            echo "<strong>Correct Answer:</strong> " . htmlspecialchars($question['correct_option']) . "<br>";

            // Highlight incorrect answers in red
            if (!$is_correct) {
                echo "<span style='color: red; font-weight: bold;'>Incorrect</span>";
            } else {
                echo "<span style='color: green; font-weight: bold;'>Correct</span>";
            }
            echo "</div><br>";
        }
    }

    // Display final score
    echo "<h2>Your score is: $score</h2>";

    // Display total wrong count in red
    echo "<h3 style='color: red;'>Total Incorrect Answers: $wrong_count</h3>";

} else {
    echo "❌ Error: No answers submitted.";
}
?>


<form action="generate_pdf.php" method="post">
    <button type="submit">Download Question Paper PDF</button>
</form>
