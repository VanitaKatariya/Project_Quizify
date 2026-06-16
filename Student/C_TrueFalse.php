<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Number of questions
$marks = isset($_GET['marks']) ? (int)$_GET['marks'] : 10;
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'C';

// Fetch random questions from the database
$query = "SELECT * FROM questions WHERE subject = ? AND question_type = ? ORDER BY RAND() LIMIT ?";
$stmt = $pdo->prepare($query);
$stmt->bindValue(1, $subject, PDO::PARAM_STR);   // Bind subject
$stmt->bindValue(2, 'True/False', PDO::PARAM_STR); // Bind question_type
$stmt->bindValue(3, $marks, PDO::PARAM_INT);     // Bind marks (limit)
$stmt->execute();

$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>True or False Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            display: flex;
            padding: 50px;
        }
        .content {
            background: white;
            padding: 0px;
            width: 100%;
            
        }
        .btn {
            background-color: #000479;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 15px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .Que_Container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;

            
        }
        .Question {
            background-color: #000479;
            color: white;
            padding: 15px;
            border-radius: 8px;
            width: 300px;
            min-height: 150px;
        }
        .p_question {
            margin-top: 0;
            font-size: 16px;
        }
        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .radio-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        input[type="radio"] {
            accent-color: #007bff;
            width: 18px;
            height: 18px;
        }
        .btn-submit {
            background-color: yellow;
            color: black;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            font-size: 16px;
        }
        .feedback {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <?php include 'Navbar.php'; ?>
    <div class="container">
        <?php include 'SidePanel.php'; ?>

        <div class="content">
        <div class="language">
            <div class="options_btn">
                <button class="btn"><a href="C_Language.php" class="btn">MCQ</a></button>
                <button class="btn"><a href="C_FillInBlanks.php" class="btn">Fill In the Blanks</a></button>
                <button class="btn"><a href="C_TrueFalse.php" class="btn">True or False</a></button>
            </div>
        </div>
<center>
          <br><br>
            <form id="quizForm">
                <div class="Que_Container">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="Question">
                            <p class="p_question"><?= htmlspecialchars($question['question_text']); ?></p>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <input type="radio" name="answer[<?= $index ?>]" id="true_<?= $index ?>" value="True">
                                    <label for="true_<?= $index ?>">True</label>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" name="answer[<?= $index ?>]" id="false_<?= $index ?>" value="False">
                                    <label for="false_<?= $index ?>">False</label>
                                </div>
                            </div>
                            <input type="hidden" name="correct_<?= $index ?>" value="<?= htmlspecialchars($question['correct_option']); ?>">
                            <p class="feedback" id="feedback_<?= $index ?>"></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn-submit" id="submitBtn" onclick="submitQuiz()">Submit</button>
            </form>
            <div id="result"></div>
        </div>
    </div>
    </center>
    <script>
    function submitQuiz() {
        let totalQuestions = document.querySelectorAll('.Question').length;
        let correctCount = 0;
        let studentResults = [];

        for (let i = 0; i < totalQuestions; i++) {
            let selectedAnswer = document.querySelector(`input[name="answer[${i}]"]:checked`);
            let correctAnswerField = document.querySelector(`input[name="correct_${i}"]`);

            if (!selectedAnswer || !correctAnswerField) {
                document.getElementById(`feedback_${i}`).innerHTML = "⚠ Please select an answer.";
                document.getElementById(`feedback_${i}`).style.color = "orange";
                continue;
            }

            let studentAnswer = selectedAnswer.value.trim();
            let correctAnswer = correctAnswerField.value.trim();
            let marksObtained = (studentAnswer.toLowerCase() === correctAnswer.toLowerCase()) ? 1 : 0;

            if (marksObtained === 1) correctCount++;

            studentResults.push({
                question_id: i,
                student_answer: studentAnswer,
                correct_answer: correctAnswer,
                marks_obtained: marksObtained
            });

            let feedbackElement = document.getElementById(`feedback_${i}`);
            if (feedbackElement) {
                if (studentAnswer === correctAnswer) {
                    feedbackElement.innerHTML = `✔ Correct!`;
                    feedbackElement.style.color = "green";
                } else {
                    feedbackElement.innerHTML = `✖ Incorrect. Correct answer: <b>${correctAnswer}</b>`;
                    feedbackElement.style.color = "red";
                }
            }
        }

        document.getElementById("result").innerHTML = `<h3>Your Score: ${correctCount}/${totalQuestions}</h3>`;

        // Send results to the server
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "save_exam_results.php", true);
        xhr.setRequestHeader("Content-Type", "application/json");
        xhr.send(JSON.stringify(studentResults));
    }
    </script>

</body>
</html>
