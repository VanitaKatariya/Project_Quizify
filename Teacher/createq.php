<?php
session_start();
include '../config/db_connect.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $question_type = $_POST['question_type'];
    $question_text = $_POST['question_text'];
    $marks = $_POST['marks'];
    $status = $_POST['status'];
    $created_at = date("Y-m-d H:i:s"); // Current timestamp

    // Initialize default values
    $option_a = $option_b = $option_c = $option_d = $correct_option = "";

    // Set options & correct answer based on question type
    if ($question_type == "MCQ") {
        $option_a = $_POST['option_a'] ?? "";
        $option_b = $_POST['option_b'] ?? "";
        $option_c = $_POST['option_c'] ?? "";
        $option_d = $_POST['option_d'] ?? "";
        $correct_option = $_POST['correct_option'] ?? "";
    } elseif ($question_type == "True/False") {
        $correct_option = $_POST['correct_option'] ?? "";
    } elseif ($question_type == "Fill in the Blanks") {
        $correct_option = $_POST['correct_option'] ?? ""; // Correct answer for Fill in the Blanks
    }

    // Check if correct_option is empty (avoid inserting NULL)
    if (empty($correct_option)) {
        echo "<script>alert('Error: Correct answer cannot be empty.');</script>";
    } else {
        // Insert into database
        $sql = "INSERT INTO questions (question_type, question_text, option_a, option_b, option_c, option_d, correct_option, marks, created_at, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssiss", $question_type, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_option, $marks, $created_at, $status);

        if ($stmt->execute()) {
            echo "<script>alert('Question added successfully!');</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    }
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question Management</title>
    <style>
        .Container {
            display: flex;
            height: 100%;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            height: 100vh;
            background: #f4f4f4;
        }
        .SidePanel {
            width: 240px;
            height: 100%;
            color: white;
            background: #000479;
        }
        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            
        }
        .form-container {
            background: #000479;
            color: white;
            padding: 20px;
            width: 400px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        .form-container input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-container button {
            width: 100%;
            padding: 10px;
            background-color: #E7A811;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .options-container {
            display: none;
        }
        .options-row {
            display: flex;
            gap: 10px;
        }
        .options-row input {
            flex: 1;
        }

        .profile {
            display: flex;
            justify-content: flex-end;
            width: 100%;
            padding-right: 20px;
        }

        .profile_Img,
        .DownAero {
            background-color: transparent;
            border: none;
            height: 45px;
            width: 45px;
            margin-left: 10px;
        }

        /* Add this CSS to make radio buttons appear on the same line */
.radio-group {
    display: flex;
    gap: 0px; /* Space between the radio buttons */
    align-items: center; /* Vertically center the radio buttons */
}

.radio-group input {
    margin-right: 10px; /* Optional, space between radio button and text */
}

    </style>


</head>
<body>


<div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>
        <div class="Content">
            <div class="profile">
                <a href="edit_teacher.php">
                    <button class="profile_Img">
                        <img class="profile_Img" src="../Images/ProfileImage.png">
                    </button>
                </a>

                <button id="arrowBtn" class="DownAero">
                    <img class="DownAero" src="../Images/DownAero.png" alt="">
                </button>

                <div id="dropdownMenu" class="dropdown">
                    <!-- <a href="#">👤 <?php echo htmlspecialchars($username); ?></a>  -->
                    <!-- <a href="logout.php" class="logout-btn">🚪 Logout</a> -->
                </div>
            </div>

<div class="content">
    <div class="form-container">
        <h2>Add New Question</h2>
        <form method="POST">
    <label>Question Type:</label>
    <select name="question_type" id="question_type" onchange="handleQuestionTypeChange()" required>
        <option value="MCQ">MCQ</option>
        <option value="Fill in the Blanks">Fill in the Blanks</option>
        <option value="True/False">True/False</option>
    </select>

    <label>Question:</label>
    <input type="text" name="question_text" required>

    <!-- Options for MCQ -->
    <div id="options-container" class="options-container">
        <label>Options:</label>
        <div class="options-row">
            <input type="text" name="option_a" placeholder="Option A">
            <input type="text" name="option_b" placeholder="Option B">
        </div>
        <div class="options-row">
            <input type="text" name="option_c" placeholder="Option C">
            <input type="text" name="option_d" placeholder="Option D">
        </div>
    </div>

    <!-- Correct Answer for MCQ, True/False, and Fill in the Blanks -->
    <div id="correct-option-container" class="options-container">
        <label id="correct-label">Correct Option:</label>
        <input type="text" name="correct_option" id="correct-option-input">
    </div>

    <label>Marks:</label>
    <input type="number" name="marks" required>

    <label>Status:</label><br>
<div class="radio-group">
    <input type="radio" name="status" value="Draft" required> Draft
    <input type="radio" name="status" value="Published" required> Published
</div>

    <br><br>
    <button type="submit">Add Question</button>
</form>

<script>
    function handleQuestionTypeChange() {
        var questionType = document.getElementById("question_type").value;
        var optionsContainer = document.getElementById("options-container");
        var correctOptionContainer = document.getElementById("correct-option-container");
        var correctLabel = document.getElementById("correct-label");
        var correctInput = document.getElementById("correct-option-input");

        if (questionType === "MCQ") {
            optionsContainer.style.display = "block";
            correctOptionContainer.style.display = "block";
            correctLabel.innerText = "Correct Option (A, B, C, D):";
            correctInput.placeholder = "Enter correct option (A/B/C/D)";
        } else if (questionType === "True/False") {
            optionsContainer.style.display = "none";
            correctOptionContainer.style.display = "block";
            correctLabel.innerText = "Correct Answer (True/False):";
            correctInput.placeholder = "Enter 'True' or 'False'";
        } else if (questionType === "Fill in the Blanks") {
            optionsContainer.style.display = "none";
            correctOptionContainer.style.display = "block";
            correctLabel.innerText = "Correct Answer:";
            correctInput.placeholder = "Enter correct word/phrase";
        } else {
            optionsContainer.style.display = "none";
            correctOptionContainer.style.display = "none";
        }
    }

    // Ensure the function runs when the page loads
    window.onload = function() {
        handleQuestionTypeChange();
    };
</script>


</body>
</html>
