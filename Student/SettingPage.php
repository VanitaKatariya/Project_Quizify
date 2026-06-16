<?php
session_start();
include '../config/db_connect.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details
$query = "SELECT username, profile_image, admission_date FROM students WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($username, $profile_image, $admission_date);
$stmt->fetch();
$stmt->close();

// Use a default profile image if no profile image exists
$profile_image = !empty($profile_image) ? $profile_image : "default.jpg";

// Define subjects and question types
$subjects = ["C", "C++", "Java", "Python", "PHP", "ASP.NET", "Digital Marketing", "Cyber Security"];
$question_types = ["MCQ", "Fill in the Blanks", "True/False"];

$subject_wise_data = [];

foreach ($subjects as $subject) {
    foreach ($question_types as $type) {
        $query = "SELECT COUNT(*) AS total, 
                         SUM(CASE WHEN student_answer = correct_answer THEN 1 ELSE 0 END) AS correct, 
                         SUM(CASE WHEN student_answer != correct_answer THEN 1 ELSE 0 END) AS wrong 
                  FROM exam_results 
                  JOIN questions ON exam_results.question_id = questions.id 
                  WHERE student_username = ? AND questions.subject = ? AND questions.question_type = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $username, $subject, $type);
        $stmt->execute();
        $stmt->bind_result($total_questions, $correct_questions, $wrong_questions);
        $stmt->fetch();
        $stmt->close();

        $subject_wise_data[$subject][$type] = [
            'total' => $total_questions ?: 0,
            'correct' => $correct_questions ?: 0,
            'wrong' => $wrong_questions ?: 0
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home Page Of Student</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { margin: 50px auto; width: 70%; }
        .div_Profile { display: flex; align-items: center; justify-content: space-between; padding: 20px; ; color: white; border-radius: 10px; }
        .ProfileImageOrName { display: flex; align-items: center;  }
        .imgOfUSer img { height: 100px; width: 100px; border-radius: 50%; object-fit: cover; border: 3px solid white; cursor: pointer; }
        .nameOfUser { margin-left: 20px; }
        .name { font-size: 22px; font-weight: bold; color: black; }
        .btn_EditProfile { background-color: #E7A811; border: none; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .btn_EditProfile:hover { background-color: #d08e0a; }
        .containerOfQuestion { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 40px; }
        .CategoryOfQuestion { padding: 15px; background: #000479; color: white; text-align: center; border-radius: 8px; font-size: 18px; }
        .results-table { background-color: #000479; color: white; width: 100%; text-align: center; margin-top: 30px; border-collapse: collapse; }
        .results-table th, .results-table td { padding: 12px; border: 1px solid white; }
        .results-table th { background-color: #E7A811; }
        .small-box { width: 90%; padding: 15px; background: white; color: #000479; text-align: center; font-size: 18px; font-weight: bold; border-radius: 8px; }
        .iconContainer {
            display: flex;
            align-items: center;
            justify-content: right;
            gap: 18px
        }

        .icon {
            height: 20px;
            width: 20px;
        }
    
        .results-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.results-row {
    display: flex;
    width: 100%;
    justify-content: space-around;
    margin-bottom: 20px;
}

.small-box {
    width: 30%;
    background: white;
    padding: 15px;
    color: #000479;
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    border-radius: 8px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

.results-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.results-table th, .results-table td {
    padding: 8px;
    border: 1px solid black;
    text-align: center;
}

.results-table th {
    background-color: #E7A811;
    color: white;
}

.icon {
    height: 20px;
    width: 20px;
}

    </style>
</head>

<body>
    <?php include 'Navbar.php'; ?>
    
    <div class="container">
        <div class="div_Profile">
            <div class="ProfileImageOrName">
                <div class="imgOfUSer">
                    <img id="profileImage" src="uploads/<?= htmlspecialchars($profile_image); ?>" alt="Profile Image" onclick="document.getElementById('profileInput').click();">
                </div>
                <form id="uploadForm" action="upload_profile.php" method="POST" enctype="multipart/form-data">
                    <input type="file" id="profileInput" name="profile_image" accept="image/*" onchange="previewImage();" style="display: none;">
                </form>
                <div class="nameOfUser">
                    <h3 class="name"><?= htmlspecialchars($username); ?></h3>
                    <label class="name">Joined <?= date("M Y", strtotime($admission_date)); ?></label>
                </div>
            </div>
            <button class="btn_EditProfile"><a href="EditProfile.php" style="text-decoration: none; color: white;">Edit Profile</a></button>
        </div>

   

        <h2 style="margin-top: 40px; color: black;">Exam Results</h2>

<div class="results-container">
    <?php 
    $count = 0; // Track subject count for row breaks
    foreach ($subject_wise_data as $subject => $data): 
        if ($count % 3 == 0): // Start a new row every 3 subjects
            echo '<div class="results-row">';
        endif;
    ?>
        <div class="small-box">
            <h3><?= $subject; ?></h3>
            <table class="results-table">
                <tr>
                    <th>Question Type</th>
                    <th><img class="icon" src="../Images/TotalQuestion.png" alt=""></th>
                    <th><img class="icon" src="../Images/TrueQuestion.png" alt=""></th>
                    <th><img class="icon" src="../Images/WrongQuestion.png" alt=""></th>
                </tr>
                <?php foreach ($data as $type => $values): ?>
                    <tr>
                        <td><?= $type; ?></td>
                        <td><?= $values['total']; ?></td>
                        <td><?= $values['correct']; ?></td>
                        <td><?= $values['wrong']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php 
        $count++;
        if ($count % 3 == 0): // Close row div after 3 subjects
            echo '</div>';
        endif;
    endforeach;
    
    // Close any unclosed row div
    if ($count % 3 != 0) {
        echo '</div>';
    }
    ?>
</div>


    <script>
        function previewImage() {
            var file = document.getElementById('profileInput').files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
                document.getElementById('uploadForm').submit();
            }
        }
    </script>
</body>
</html>
