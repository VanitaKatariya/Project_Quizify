<?php
session_start();

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_id'])) {  
    header("Location: teacher_login.php");
    exit();
}

// Assign session variable to a local variable
$teacher_id = $_SESSION['teacher_id'];  

include '../config/db_connect.php';

// Fetch teacher details from the database
$query = "SELECT username, profile_image FROM teachers WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$stmt->bind_result($username, $profile_image);
$stmt->fetch();
$stmt->close();

// Fetch required counts: Total students, total questions, published questions, pending questions
$total_counts_query = "
    SELECT 
        (SELECT COUNT(*) FROM students) AS total_students,
        (SELECT COUNT(*) FROM questions) AS total_questions,
        (SELECT COUNT(*) FROM questions WHERE status = 'Published') AS published_questions,
        (SELECT COUNT(*) FROM questions WHERE status = 'Pending') AS pending_questions";

$total_counts_result = mysqli_query($conn, $total_counts_query);
$total_counts_row = mysqli_fetch_assoc($total_counts_result);

$total_students = $total_counts_row['total_students'];
$total_questions = $total_counts_row['total_questions'];
$published_questions = $total_counts_row['published_questions'];
$pending_questions = $total_counts_row['pending_questions'];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Dashboard</title>
    <style>
       .Container {
            display: flex;
            height: 100%;
        }

        .Content {
            align-items: center;
            height: 50px;
            width: 100%;
            display: grid;
            padding: 40px;
        }

        .profile {
            display: flex;
            justify-content: end;
        }

        .profile_Img,
        .DownAero {
            background-color: transparent;
            border: none;
            height: 45px;
            width: 45px;
        }


        .box {
            background-color:#E7A811;
            color: white;
            height: 130px;
            width: 240px;
            padding: 15px;
            border-radius: 5px;
        }

        .box_Container {
            margin-top: 70px;
            display: flex;
            align-items: start;
            gap: 30px;
        }

        .Create_Question {
            color: white;
            background-color:#E7A811;
            border: none;
            padding: 15px;
            border-radius: 5px;
        }

        .heading {
            margin-top: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

             /* Modal Styles */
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

        .main {
            background-color: #000479;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
        }

        .setting_div {
            width: 100%;
        }

        .heading_div {
            margin-bottom: 20px;
        }

        .Heading h2 {
            color: white;
            margin: 0;
        }

        .otherDetails {
            display: grid;
            gap: 20px;
        }

        .Question, .QUestionCategory, .timeDUration {
            display: grid;
            gap: 8px;
        }

        .lbllabel, .lbltime {
            color: white;
        }

        .txtQuestion, .txtdate, select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #3a4f62;
            background-color: white;
        }

        select {
            height: 40px;
        }

        .btns {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btnPublish, .btnDraft {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            flex: 1;
        }

        .btnPublish {
            background-color: #27AE60;
            color: white;
        }

        .btnDraft {
            background-color: #858d92;
            color: white;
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
    </style>
</head>

<body>
    <div class="Container">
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
                    <a href="#">👤 <?php echo htmlspecialchars($username); ?></a> <!-- Fixed username -->
                    <a href="logout.php" class="logout-btn">🚪 Logout</a>
                </div>
            </div>

            <div class="details">
                <div class="heading">
                    <h1 class="heading">Dashboard</h1>
                </div>
                <div class="box_Container">
    <div class="box">
        <h2 class="number"><?php echo $total_students; ?></h2>
        <label class="total">TOTAL STUDENTS</label>
    </div>
    <div class="box">
        <h2 class="number"><?php echo $total_questions; ?></h2>
        <label class="total">TOTAL QUESTIONS</label>
    </div>
    <div class="box">
        <h2 class="number"><?php echo $published_questions; ?></h2>
        <label class="total">PUBLISHED QUESTIONS</label>
    </div>
    <div class="box">
        <h2 class="number"><?php echo $pending_questions; ?></h2>
        <label class="total">PENDING QUESTIONS</label>
    </div>
</div>

            </div>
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
</body>
</html>
