<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['username'])) {
    header("Location: student_login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch student data
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

$query = "SELECT id, name, mobile, address, admission_date FROM students 
          WHERE name LIKE ? OR mobile LIKE ? OR id LIKE ? 
          ORDER BY admission_date DESC";

$stmt = $pdo->prepare($query);
$searchParam = "%{$searchTerm}%";
$stmt->execute([$searchParam, $searchParam, $searchParam]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .Container {
            display: flex;
            min-height: 100vh;
        }

        .SideBar {
            width: 250px;
            background: #000479;
            padding: 20px;
            color: white;
        }

        .Content {
            flex: 1;
            padding: 20px;
        }

        .profile-container {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .profile_Img img, .DownAero img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
        }

        .profile-menu {
            position: absolute;
            top: 60px;
            right: 20px;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            width: 200px;
            padding: 10px;
            display: none;
            z-index: 1000;
        }

        .search_container {
            width: 100%;
            margin-bottom: 20px;
        }

        .search_input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #000479;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no_result {
            text-align: center;
            color: red;
            font-size: 18px;
            margin-top: 10px;
        }

        .logout-button {
            width: 100%;
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 8px;
            cursor: pointer;
            border-radius: 5px;
        }

        .logout-button:hover {
            background-color: #c9302c;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .btn_Add_Teacher {
            color: white;
            background-color: #E7A811;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>

<body>

<div class="Container">
    <!-- Sidebar -->
    <div class="SideBar">
        <?php include 'SidePanel.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="Content">
        <!-- Profile Section -->
        <div class="profile-container">
            <button class="profile_Img" onclick="redirectToEditAdmin()">
                <img src="../Images/ProfileImage.png" alt="Profile Image">
            </button>
            <button class="DownAero" onclick="toggleProfileMenu()">
                <img src="../Images/DownAero.png" alt="Down Arrow">
            </button>
        </div>

        <!-- Admin Profile Dropdown Menu -->
        <div id="profileMenu" class="profile-menu">
            <div class="admin-info">
                <p class="admin-name">👤 <?php echo $_SESSION['username'] ?? 'Admin'; ?></p>
            </div>
            <button class="logout-button" onclick="window.location.href='logout.php'"> 🚪 Logout</button>
        </div>

        <!-- Navigation -->
        <div class="nav ">
            <h1>Students List</h1>
            <button class="btn_Add_Teacher" onclick="window.location.href='add_student.php';">Add New Student</button>
        </div>

        <!-- Search Bar -->
        <div class="search_container">
            <input type="search" id="search_student" class="search_input" placeholder="Search Student">
        </div>

        <!-- Student Table -->
        <div id="student_list">
            <table>
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>MOBILE NO.</th>
                        <th>ADDRESS</th>
                        <th>JOIN DATE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student['name']) ?></td>
                                <td><?= htmlspecialchars($student['mobile']) ?></td>
                                <td><?= htmlspecialchars($student['address']) ?></td>
                                <td><?= htmlspecialchars(date("d M, Y", strtotime($student['admission_date']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="no_result">No students found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function redirectToEditAdmin() {
    window.location.href = "edit_admin.php";
}

function toggleProfileMenu() {
    var profileMenu = document.getElementById('profileMenu');
    profileMenu.style.display = (profileMenu.style.display === "block") ? "none" : "block";
}

// Close dropdown if clicked outside
document.addEventListener("click", function(event) {
    var profileMenu = document.getElementById('profileMenu');
    var profileButton = document.querySelector(".DownAero");

    if (!profileMenu.contains(event.target) && !profileButton.contains(event.target)) {
        profileMenu.style.display = "none";
    }
});

$(document).ready(function(){
    $("#search_student").on("keyup", function(){
        var searchTerm = $(this).val();
        $.ajax({
            url: window.location.href,
            method: "POST",
            data: { search: searchTerm },
            success: function(response) {
                var updatedTable = $(response).find("#student_list").html();
                $("#student_list").html(updatedTable);
            }
        });
    });
});
</script>

</body>
</html>
