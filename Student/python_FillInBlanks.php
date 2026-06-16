<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['username'])) {
    header("Location: student_login.php");
    exit();
}

// Number of questions
$marks = isset($_GET['marks']) ? (int)$_GET['marks'] : 10;
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'Python';

// Fetch random questions from the database
$query = "SELECT * FROM questions WHERE subject = ? AND question_type = ? ORDER BY RAND() LIMIT ?";
$stmt = $pdo->prepare($query);
$stmt->bindValue(1, $subject, PDO::PARAM_STR);   // Bind subject (e.g., 'C')
$stmt->bindValue(2, 'Fill in the Blanks', PDO::PARAM_STR);      // Bind question_type as 'Fill in the Blanks'
$stmt->bindValue(3, $marks, PDO::PARAM_INT);     // Bind marks as integer (limit)
$stmt->execute();

$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<html>
<head>
    <title>Php Fill in the blanks Page</title>
    <style>
/* Main Container */
.content {
    width: 100%;
    max-width: 1200px;
    margin: auto;
    background: white;
    padding-left: 75px;
}

/* Language Section */
.language {
    padding: 35px 0;
}

/* Buttons */
.btn {
    background-color: #000479;
    color: white;
    padding: 13px;
    border-radius: 7px;
    font-size: 15px;
    border: none;
    text-decoration: none;
    cursor: pointer;
}

.btn-submit {
    background-color: yellow;
    color: black;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

/* Radio Buttons */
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

/* Questions Grid */
.Que_Container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    justify-content: center;
    align-items: start;
    width: 100%;
    max-width: 1000px;
    /* margin: auto; */
}

/* Question Box */
.Question {
    background-color: #000479;
    color: white;
    padding: 20px;
    border-radius: 7px;
    font-size: 15px;
    border: none;
    width: 300px;
    height: 185px;
    max-width: 100%;
    box-sizing: border-box;
    cursor: pointer;
    transition: all 0.3s ease;
}

.Question:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.p_question {
    margin-top: 0;
}

/* Modal Popup */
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

.Mcq_Popup {
    background-color: #000479;
    padding: 20px;
    border-radius: 8px;
    max-width: 600px;
    position: relative;
    color: white;
}

/* Modal Heading */
.heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.title {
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
    border-color: white;
    margin: 15px 0;
}

/* Submit Button */
.Submit {
    grid-column: span 3;
    text-align: center;
    display: block;
    margin: auto;
}

/* Note Text */
.note {
    color: #858d92;
    font-size: 0.9em;
    margin-top: 15px;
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
                    <button class="btn"><a href="python_Language.php" class="btn">MCQ</a></button>
                    <button class="btn"><a href="python_FillInBlanks.php" class="btn">Fill In the Blanks</a></button>
                    <button class="btn"><a href="python_TrueFalse.php" class="btn">True or False</a></button>
                </div>
            </div>
         <form id="quizForm" action="submit_quiz.php" method="POST">
            <div class="Que_Container">
              
                    <?php foreach ($questions as $index => $question): ?>
                    <div class="Question">
                        <h5><?php echo htmlspecialchars($question['question_text']); ?></h5>
                        <input type="text" name="answer[<?php echo $index; ?>]" data-question-id="<?php echo $question['id']; ?>" required>
                        <?php 
                        // Check if 'correct_answer' is set and not empty
                        $correct_answer = isset($question['correct_answer']) ? htmlspecialchars($question['correct_answer']) : '';
                        ?>
                        <input type="hidden" name="correct_<?php echo $index; ?>" value="<?php echo $correct_answer; ?>">
                        <p id="feedback_<?php echo $index; ?>"></p>
                    </div>
                    <?php endforeach; ?>
                    <button type="button" class="Submit btn-submit" id="submitBtn" onclick="submitQuiz()">Submit</button>
                    <div id="result"></div>
                </form>
            </div>
        </div>
    </div>

    <script>
function submitQuiz() {
    let totalQuestions = document.querySelectorAll('.Question').length;
    let correctCount = 0;
    let studentResults = [];
    let hasEmptyFields = false; // Flag to check empty fields

    for (let i = 0; i < totalQuestions; i++) {
        let inputField = document.querySelector(`input[name="answer[${i}]"]`);
        let correctAnswerField = document.querySelector(`input[name="correct_${i}"]`);

        if (!inputField || !correctAnswerField) continue; // Skip if missing elements

        let studentAnswer = inputField.value.trim();
        let correctAnswer = correctAnswerField.value.trim();
        let questionId = inputField.dataset.questionId;

        // Check if the answer is empty
        if (studentAnswer === "") {
            hasEmptyFields = true;
            inputField.style.border = "2px solid red"; // Highlight empty fields
            continue; // Skip processing empty answers
        } else {
            inputField.style.border = "1px solid #ccc"; // Reset border if filled
        }

        let marksObtained = (studentAnswer.toLowerCase() === correctAnswer.toLowerCase()) ? 1 : 0;

        if (marksObtained === 1) correctCount++;

        studentResults.push({
            question_id: questionId,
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

    // Prevent submission if any field is empty
    if (hasEmptyFields) {
        alert("Please fill all answers before submitting.");
        return;
    }

    document.getElementById("result").innerHTML = `<h3>Your Score: ${correctCount}/${totalQuestions}</h3>`;

    // Send results to the server
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "save_exam_results.php", true); // Make sure to replace with actual PHP file
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.send(JSON.stringify(studentResults));

    alert("Quiz submitted successfully!");
}
</script>


</body>

</html>
