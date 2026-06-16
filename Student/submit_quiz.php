<?php
include '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $answers = $_POST['answer'];
    $total_questions = count($answers);
    $correct_count = 0;

    echo "<h3>Your Answers</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Question</th><th>Your Answer</th><th>Correct Answer</th><th>Result</th></tr>";

    foreach ($answers as $question_id => $user_answer) {
        // Fetch question and correct answer from the database
        $stmt = $pdo->prepare("SELECT question_text, correct_answer FROM fill_blank_questions WHERE id = ?");
        $stmt->execute([$question_id]);
        $question = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($question) {
            $correct_answer = trim(strtolower($question['correct_answer']));
            $user_answer = trim(strtolower($user_answer));
            $is_correct = ($user_answer === $correct_answer);

            if ($is_correct) {
                $correct_count++;
            }

            echo "<tr>";
            echo "<td>{$question['question_text']}</td>";
            echo "<td>{$user_answer}</td>";
            echo "<td>{$question['correct_answer']}</td>";
            echo "<td>" . ($is_correct ? "✅ Correct" : "❌ Incorrect") . "</td>";
            echo "</tr>";
        }
    }

    echo "</table>";

    // Display Total Score
    echo "<h3>Total Score: $correct_count / $total_questions</h3>";
} else {
    echo "❌ No answers submitted.";
}
?>
