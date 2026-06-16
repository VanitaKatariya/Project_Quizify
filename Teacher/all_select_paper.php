<?php

session_start();
include '../config/db_connect.php';



if (!isset($_SESSION['teacher_id'])) {  
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];

$query = "SELECT username, profile_image FROM teachers WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$stmt->bind_result($username, $profile_image);
$stmt->fetch();
$stmt->close();

// Fetch unique subjects from the database
$subjectsQuery = $pdo->query("SELECT DISTINCT subject FROM questions WHERE status = 1 ORDER BY subject ASC");
$subjects = $subjectsQuery->fetchAll(PDO::FETCH_COLUMN);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $total_marks = (int) $_POST['marks'];
    $mcq_marks = isset($_POST['mcq_marks']) ? (int) $_POST['mcq_marks'] : 0;
    $fill_marks = isset($_POST['fill_marks']) ? (int) $_POST['fill_marks'] : 0;
    $truefalse_marks = isset($_POST['truefalse_marks']) ? (int) $_POST['truefalse_marks'] : 0;

    // Convert marks into question counts (Assume 1 mark per question)
    $mcq_count = $mcq_marks;
    $fill_count = $fill_marks;
    $truefalse_count = $truefalse_marks;

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO selected_papers (subject, total_marks, mcq_count, fill_count, truefalse_count, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$subject, $total_marks, $mcq_count, $fill_count, $truefalse_count]);

    // Redirect to download page
    header("Location: download_subject_pdf.php?subject=" . urlencode($subject));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Questions PDF</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            height: 100vh;
            background-color: #f4f4f4;
        }
        /* Sidebar */
        /* .sidebar {
            width: 250px;
            background: #333;
            padding: 20px;
            color: white;
            height: 100vh;
        } */
        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            width: calc(100% - 250px);
        }
        /* Profile Section */
        .profile {
            position: absolute;
            top: 15px;
            right: 20px;
            display: flex;
            align-items: center;
        }
        .profile_Img,
        .DownAero {
            background-color: transparent;
            border: none;
            height: 45px;
            width: 45px;
            cursor: pointer;
        }
        /* Dropdown menu */
        .dropdown {
            display: none;
            position: absolute;
            right: 10px;
            top: 60px;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 180px;
            text-align: center;
            z-index: 100;
        }
        .dropdown a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: black;
        }
        .dropdown a:hover {
            background-color: #f1f1f1;
        }
        .dropdown.show {
            display: block;
        }
        /* Form Box */
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        h2 {
            font-size: 18px;
            font-weight: bold;
            color: black;
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            text-align: left;
        }
        select, input[type="number"] {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        button {
            color: white;
            border: none;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            background: #E7A811;
        }
        input[type="checkbox"] {
            margin-right: 5px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <?php include 'SidePanel.php'; ?>
    </div>

    <div class="main-content">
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
                <a href="#">👤 <?php echo htmlspecialchars($username); ?></a>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </div>

        <div class="container">
            <h2>Select Subject, Marks & Question Type</h2>

            <form action="" method="POST" onsubmit="return validateMarks()"> 
                <label for="subject">Select Subject:</label>
                <select name="subject" id="subject" required>
                    <option value="">-- Select Subject --</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= htmlspecialchars($subject) ?>"> <?= htmlspecialchars($subject) ?> </option>
                    <?php endforeach; ?>
                </select>

                <label for="marks">Select Total Marks:</label>
                <select name="marks" id="marks" required onchange="updateSelection()">
                    <option value="">-- Select Marks --</option>
                    <option value="10">10 Marks</option>
                    <option value="20">20 Marks</option>
                    <option value="25">25 Marks</option>
                    <option value="30">30 Marks</option>
                </select>

                <label>Select Question Type & Allocate Marks:</label>

                <input type="checkbox" id="mcq_checkbox" name="question_type[]" value="MCQ" onclick="toggleInput('mcq_marks', this)"> MCQ <br>
                <input type="number" id="mcq_marks" name="mcq_marks" min="0" placeholder="Marks for MCQs" disabled oninput="updateSelection()">
                
                <input type="checkbox" id="fill_checkbox" name="question_type[]" value="Fill in the Blanks" onclick="toggleInput('fill_marks', this)"> Fill in the Blanks <br>
                <input type="number" id="fill_marks" name="fill_marks" min="0" placeholder="Marks for Fill in the Blanks" disabled oninput="updateSelection()">
                
                <input type="checkbox" id="truefalse_checkbox" name="question_type[]" value="True/False" onclick="toggleInput('truefalse_marks', this)"> True/False <br>
                <input type="number" id="truefalse_marks" name="truefalse_marks" min="0" placeholder="Marks for True/False" disabled oninput="updateSelection()">
                
                <button type="submit">Download PDF</button>
            </form>
        </div>
    </div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let arrowBtn = document.getElementById("arrowBtn");
        let dropdownMenu = document.getElementById("dropdownMenu");

        arrowBtn.addEventListener("click", function (event) {
            event.stopPropagation();
            dropdownMenu.classList.toggle("show");
        });

        document.addEventListener("click", function (event) {
            if (!arrowBtn.contains(event.target) && !dropdownMenu.contains(event.target)) {
                dropdownMenu.classList.remove("show");
            }
        });
    });
</script>



<script>
        function toggleInput(inputId, checkbox) {
            let inputField = document.getElementById(inputId);
            inputField.disabled = !checkbox.checked;
            if (!checkbox.checked) {
                inputField.value = '';
            }
            updateSelection();
        }

        function updateSelection() {
            let totalMarks = parseInt(document.getElementById("marks").value) || 0;

            let mcqCheckbox = document.getElementById("mcq_checkbox");
            let fillCheckbox = document.getElementById("fill_checkbox");
            let trueFalseCheckbox = document.getElementById("truefalse_checkbox");

            let mcqMarksInput = document.getElementById("mcq_marks");
            let fillMarksInput = document.getElementById("fill_marks");
            let trueFalseMarksInput = document.getElementById("truefalse_marks");

            let mcqMarks = parseInt(mcqMarksInput.value) || 0;
            let fillMarks = parseInt(fillMarksInput.value) || 0;
            let trueFalseMarks = parseInt(trueFalseMarksInput.value) || 0;

            let allocatedMarks = mcqMarks + fillMarks + trueFalseMarks;
            let remainingMarks = totalMarks - allocatedMarks;

            // Prevent over-allocation of marks
            mcqMarksInput.max = remainingMarks + mcqMarks;
            fillMarksInput.max = remainingMarks + fillMarks;
            trueFalseMarksInput.max = remainingMarks + trueFalseMarks;

            // Adjust values if they exceed available marks
            if (mcqMarks > mcqMarksInput.max) mcqMarksInput.value = mcqMarksInput.max;
            if (fillMarks > fillMarksInput.max) fillMarksInput.value = fillMarksInput.max;
            if (trueFalseMarks > trueFalseMarksInput.max) trueFalseMarksInput.value = trueFalseMarksInput.max;

            // Disable checkboxes if marks are fully allocated
            if (remainingMarks === 0) {
                if (!mcqCheckbox.checked) mcqCheckbox.disabled = true;
                if (!fillCheckbox.checked) fillCheckbox.disabled = true;
                if (!trueFalseCheckbox.checked) trueFalseCheckbox.disabled = true;
            } else {
                mcqCheckbox.disabled = false;
                fillCheckbox.disabled = false;
                trueFalseCheckbox.disabled = false;
            }
        }

        function validateMarks() {
            let totalMarks = parseInt(document.getElementById("marks").value) || 0;
            let mcqMarks = parseInt(document.getElementById("mcq_marks").value) || 0;
            let fillMarks = parseInt(document.getElementById("fill_marks").value) || 0;
            let trueFalseMarks = parseInt(document.getElementById("truefalse_marks").value) || 0;
            let sumMarks = mcqMarks + fillMarks + trueFalseMarks;

            if (sumMarks !== totalMarks) {
                alert("Total allocated marks should be equal to selected marks.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
