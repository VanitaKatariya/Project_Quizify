<?php
// Database connection
session_start();
include '../config/db_connect.php'; // Include your database connection file

// Initialize search term as an empty string if it is not set
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

// Modify the SQL queries to add a WHERE clause if the search term is provided
$fill_blank_sql = "SELECT id, question_text, 'Fill in the Blanks' AS type, status FROM questions WHERE question_text LIKE '%$searchTerm%'";
$fill_blank_result = $conn->query($fill_blank_sql);

$mcq_sql = "SELECT id, question_text, 'MCQ' AS type, status FROM questions WHERE question_text LIKE '%$searchTerm%'";
$mcq_result = $conn->query($mcq_sql);

$true_false_sql = "SELECT id, question_text, 'True/False' AS type, status FROM questions WHERE question_text LIKE '%$searchTerm%'";
$true_false_result = $conn->query($true_false_sql);

// Combine results
$questions = [];

if ($fill_blank_result->num_rows > 0) {
    while ($row = $fill_blank_result->fetch_assoc()) {
        $questions[] = $row;
    }
}

if ($mcq_result->num_rows > 0) {
    while ($row = $mcq_result->fetch_assoc()) {
        $questions[] = $row;
    }
}

if ($true_false_result->num_rows > 0) {
    while ($row = $true_false_result->fetch_assoc()) {
        $questions[] = $row;
    }
}

$conn->close();
?>



<!DOCTYPE html>
<html>

<head>
    <title>Question List</title>
    <style>
        .Container {
            display: flex;
            height: 100%;
        }

        .Content {
            align-items: center;
            width: 100%;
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

        .nav {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .Create_Question {
            color: white;
            background-color: #E7A811;
            border: none;
            padding: 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .table-wrapper {
            margin-top: 30px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .questions-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .questions-table th {
            background-color: #000479;
            color: white;
            padding: 15px;
            font-weight: 500;
        }

        .search_Question {
            height: 35px;
            width: 100%;
            padding: 17px;
        }


        .questions-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .questions-table tr:hover {
            background-color: #f8f9fa;
        }

        @media screen and (max-width: 768px) {
            .table-wrapper {
                overflow-x: auto;
            }

            .questions-table {
                min-width: 800px;
            }
        }
        .profile_Img,
        .DownAero {
            background-color: transparent;
            border: none;
            height: 45px;
            width: 45px;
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

            <div class="nav">
                <h1>All Questions</h1>
                <button class="Create_Question" onclick="window.location.href='createq.php'">Create New Question</button>
            </div>
            <div class="search_Question">
                <form method="POST" action="">
                    <input type="search" name="search" class="search_Question" placeholder="Search Question" value="<?php echo htmlspecialchars($searchTerm); ?>">
                </form>
            </div>

            <div class="table-wrapper">
    <table class="questions-table">
        <thead>
            <tr>
                <th>UID</th>
                <th>Question</th>
                <th>Type</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions as $question) { ?>
                <tr>
                    <td>Q<?php echo $question['id']; ?></td>
                    <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                    <td><?php echo $question['type']; ?></td> <!-- Changed from 'question_type' to 'type' -->
                    <td><?php echo $question['status']; ?></td> <!-- Added for the status field -->
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>



        </div>
    </div>
</body>

</html>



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