<?php
// Include database connection
include '../config/db_connect.php';

session_start(); // Start session

if (!isset($_SESSION['username'])) {
    header("Location: admin_Login.php"); // Redirect if not logged in
    exit;
}

$username = $_SESSION['username'];



// Query to fetch the total number of students, teachers, and questions
$total_students_query = "SELECT COUNT(*) as total_students FROM students";
$total_teachers_query = "SELECT COUNT(*) as total_teachers FROM teachers";
$total_questions_query = "
    SELECT 
        (SELECT COUNT(*) FROM true_false_questions) + 
        (SELECT COUNT(*) FROM mcq_questions) + 
        (SELECT COUNT(*) FROM fill_blank_questions) 
        AS total_questions
";

// Execute the queries
$total_students_result = mysqli_query($conn, $total_students_query);
$total_teachers_result = mysqli_query($conn, $total_teachers_query);
$total_questions_result = mysqli_query($conn, $total_questions_query);

// Fetch the results
$total_students = mysqli_fetch_assoc($total_students_result)['total_students'];
$total_teachers = mysqli_fetch_assoc($total_teachers_result)['total_teachers'];
$total_questions = mysqli_fetch_assoc($total_questions_result)['total_questions'];
?>

<html>
<head>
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

        .details {
            margin-top: 100px;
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

        /* Profile Menu Dropdown Styles */
        .profile-menu {
            position: absolute;
            top: 60px;
            right: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            padding: 10px;
            border-radius: 8px;
            width: 200px;
            z-index: 1000;
        }

        .admin-info {
            text-align: center;
        }

        .admin-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        .admin-name,
        .admin-email {
            margin: 10px 0;
            font-size: 16px;
        }

        .logout-button {
            background-color: #f44336;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout-button:hover {
            background-color: #d32f2f;
        }

        .profile_Img {
    display: flex;
    justify-content: flex-end;  /* Aligning the profile image to the right */
    align-items: center;
}

.profile_Img img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    /* Optional: You can add a margin to separate it from other elements */
    margin-right: 10px;
}


.profile-container {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.profile_Img img, .DownAero img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    cursor: pointer;
}

.profile-menu {
    position: absolute;
    top: 70px; /* Adjusted for proper placement */
    right: 20px;
    background-color: #fff;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    padding: 10px;
    border-radius: 8px;
    width: 200px;
    z-index: 1000;
    display: none;
}


    </style>
   
</head>

<body>
    <div class="Container">
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>
        <div class="profile-container">
    <button class="profile_Img" onclick="redirectToEditAdmin()">
        <img src="../Images/ProfileImage.png" alt="Profile Image">
    </button>

<script>
function redirectToEditAdmin() {
    window.location.href = "edit_admin.php"; // edit_admin.php  Redirect to admin edit page
}
</script>


    <button class="DownAero" onclick="toggleProfileMenu()">
        <img src="../Images/DownAero.png" alt="Down Arrow">
    </button>
</div>

<!-- Admin Profile Dropdown Menu -->
<div id="profileMenu" class="profile-menu">
    <div class="admin-info">
        <!-- <img src="../Images/ProfileImage.png" alt="Admin Image" class="admin-image"> -->
        <p class="admin-name">👤 <?php echo  isset($_SESSION ['username']) ? $_SESSION['username'] : 'Admin Name'; ?></p>
        
    </div>
    <button class="logout-button" onclick="window.location.href='logout.php'"> 🚪 Logout</button>
</div>

<div class="details">
                <div class="heading">
                    <h1 class="heading">Dashboard</h1>
                </div>
                <div class="box_Container">
                    <div class="box">
                        <h2 class="number"><?= $total_students ?></h2>
                        <label class="total">TOTAL STUDENTS</label>
                    </div>
                    <div class="box">
                        <h2 class="number"><?= $total_teachers ?></h2>
                        <label class="total">TOTAL TEACHERS</label>
                    </div>
                   
                </div>
            </div>
        </div>
    </div>


</body>

<script>
        function toggleProfileMenu() {
            var profileMenu = document.getElementById('profileMenu');
            if (profileMenu.style.display === "none") {
                profileMenu.style.display = "block";
            } else {
                profileMenu.style.display = "none";
            }
        }
    </script>

</html>
