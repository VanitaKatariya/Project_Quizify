<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['username'])) {
    header("Location: student_login.php");
    exit();
}

// Number of questions
$marks = isset($_GET['marks']) ? (int)$_GET['marks'] : 10;
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'C++';

// Fetch random questions from the database
$query = "SELECT * FROM questions WHERE subject = ? AND question_type = ? ORDER BY RAND() LIMIT ?";
$stmt = $pdo->prepare($query);
$stmt->bindValue(1, $subject, PDO::PARAM_STR);   // Bind subject (e.g., 'C')
$stmt->bindValue(2, 'MCQ', PDO::PARAM_STR);      // Bind question_type as 'MCQ'
$stmt->bindValue(3, $marks, PDO::PARAM_INT);     // Bind marks as integer (limit)
$stmt->execute();

$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
  
<html>
<head>
    <title>Php MCQ Page</title>
    <style>
        .container {
            display: flex;
        }

        .language {
            padding-bottom: 35px;
            padding-top: 35px;
        }

        .btn {
            background-color: #2C3F4F;
            color: white;
            padding: 13px;
            border-radius: 7px;
            font-size: 15px;
            border: none;
            text-decoration: none;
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

        label {
            cursor: pointer;
        }

        .Que_Container {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .Question {
            background-color: #2C3F4F;
            color: white;
            padding: 20px;
            border-radius: 7px;
            font-size: 15px;
            border: none;
            width: 300px;
            height: 185px;
        }

        .p_question {
            margin-top: 0;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal.show {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .Question {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .Question:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .Mcq_Popup {
            background-color: #2c3f4f;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            width: 90%;
            position: relative;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .title {
            color: white;
            margin: 0;
        }

        .IconOfClose {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        .IconOfClose img {
            width: 20px;
            height: 20px;
        }

        .hr {
            border-color: #3a4f62;
            margin: 15px 0;
        }

        .Submit {
            background-color: #858d92;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
        }

        .Submit:hover {
            background-color: #6c757d;
        }

        .note {
            color: #858d92;
            font-size: 0.9em;
            margin-top: 15px;
        }

        .btn-submit {
            background-color: #2C3F4F;
            color: white;
            padding: 13px;
            border-radius: 7px;
            font-size: 15px;
            border: none;
            margin-top: 20px;
            cursor: pointer;
        }
        .correct {
            color: green;
            font-weight: bold;
        }
        .incorrect {
            color: red;
            font-weight: bold;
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
                <button class="btn"><a href="C+_Mcq.php" class="btn">MCQ</a></button>
                    <button class="btn"><a href="C+_FillInBlanks.php" class="btn">Fill In the Blanks</a></button>
                    <button class="btn"><a href="C+_TrueFalse.php" class="btn">True or False</a></button>
                </div>
            </div>
            <div class="Que_Container">
            <form id="mcqForm">
    <div class="Que_Container">
        <?php foreach ($questions as $index => $question): ?>
            <?php
            $correctAnswer = "";
            if ($question['correct_option'] == 'A') $correctAnswer = $question['option_a'];
            if ($question['correct_option'] == 'B') $correctAnswer = $question['option_b'];
            if ($question['correct_option'] == 'C') $correctAnswer = $question['option_c'];
            if ($question['correct_option'] == 'D') $correctAnswer = $question['option_d'];
            ?>
            
            <div class="Question">
                <p><?= ($index + 1) . ". " . htmlspecialchars($question['question_text']) ?></p>
                <div>
                    <input type="radio" name="answer_<?= $index ?>" value="<?= htmlspecialchars($question['option_a']) ?>"> <?= htmlspecialchars($question['option_a']) ?><br>
                    <input type="radio" name="answer_<?= $index ?>" value="<?= htmlspecialchars($question['option_b']) ?>"> <?= htmlspecialchars($question['option_b']) ?><br>
                    <input type="radio" name="answer_<?= $index ?>" value="<?= htmlspecialchars($question['option_c']) ?>"> <?= htmlspecialchars($question['option_c']) ?><br>
                    <input type="radio" name="answer_<?= $index ?>" value="<?= htmlspecialchars($question['option_d']) ?>"> <?= htmlspecialchars($question['option_d']) ?><br>
                </div>
                <p id="feedback_<?= $index ?>"></p>
                <input type="hidden" name="correct_<?= $index ?>" value="<?= htmlspecialchars($correctAnswer) ?>">
                <input type="hidden" name="question_id_<?= $index ?>" value="<?= $question['id'] ?>">
            </div>
        <?php endforeach; ?>
    </div>

    <button type="button" class="btn-submit" id="submitBtn" onclick="submitQuiz()">Submit</button>
</form>

<div id="result"></div>

<script>
function submitQuiz() {
    let totalQuestions = document.querySelectorAll('.Question').length;
    let correctCount = 0;
    let studentResults = [];

    for (let i = 0; i < totalQuestions; i++) {
        let selectedAnswer = document.querySelector(`input[name="answer_${i}"]:checked`);
        let correctAnswer = document.querySelector(`input[name="correct_${i}"]`).value.trim();
        let questionId = document.querySelector(`input[name="question_id_${i}"]`).value;
        let studentAnswer = selectedAnswer ? selectedAnswer.value.trim() : "Not Answered";
        let marksObtained = (studentAnswer === correctAnswer) ? 1 : 0;

        if (marksObtained === 1) correctCount++;

        studentResults.push({
            question_id: questionId,
            student_answer: studentAnswer,
            correct_answer: correctAnswer,
            marks_obtained: marksObtained
        });

        let feedbackElement = document.getElementById(`feedback_${i}`);
        if (feedbackElement) {
            if (selectedAnswer) {
                if (studentAnswer === correctAnswer) {
                    feedbackElement.innerHTML = `✔ Correct!`;
                    feedbackElement.className = "correct";
                } else {
                    feedbackElement.innerHTML = `✖ Incorrect. Correct answer: <b>${correctAnswer}</b>`;
                    feedbackElement.className = "incorrect";
                }
            } else {
                feedbackElement.innerHTML = `✖ No answer selected. Correct answer: <b>${correctAnswer}</b>`;
                feedbackElement.className = "incorrect";
            }
        }
    }

    document.getElementById("result").innerHTML = `<h3>Your Score: ${correctCount}/${totalQuestions}</h3>`;

    // Send results to server
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "save_exam_results.php", true);
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.send(JSON.stringify(studentResults));
}
</script>


            </div>
        </div>
  </div>

</body>

</html>