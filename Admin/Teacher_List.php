<?php
// Include database connection
include '../config/db_connect.php';

session_start(); // Start session


if (!isset($_SESSION['username'])) {
    header("Location: admin_Login.php"); // Redirect if not logged in
    exit;
}

$username = $_SESSION['username'];


// Fetch teacher data
$teacher_query = "SELECT name, mobile, id, address, join_date FROM teachers";
$teacher_result = mysqli_query($conn, $teacher_query);
?>

<html>

<head>
    <title>Teacher List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .Container {
            display: flex;
            min-height: 100vh;
        }

        .SideBar {
            width: 250px;
            background-color: #000479;
            color: white;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
        }

        .Content {
            flex: 1;
            padding: 40px;
            margin-left: 250px; /* Adjust for sidebar width */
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
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
        }

        .profile-menu {
            position: absolute;
            top: 70px;
            right: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            padding: 10px;
            border-radius: 8px;
            width: 200px;
            z-index: 1000;
            display: none;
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
            margin-top:60px;
        }

        .search_teacher {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-top: 10px;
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

        <div class="Content">
            <div class="profile-container">
                <button class="profile_Img" onclick="redirectToEditAdmin()">
                    <img src="../Images/ProfileImage.png" alt="Profile Image">
                </button>
                <button class="DownAero" onclick="toggleProfileMenu()">
                    <img src="../Images/DownAero.png" alt="Down Arrow">
                </button>
            </div>

            <div id="profileMenu" class="profile-menu">
                <p class="admin-name">👤 <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin Name'; ?></p>
                <button class="logout-button" onclick="window.location.href='logout.php'"> 🚪 Logout</button>
            </div>

            <div class="nav">
                <h1>Teacher List</h1>
                <button class="btn_Add_Teacher" onclick="window.location.href='add_teacher.php';">Add New Teacher</button>
            </div>

            <input type="search" id="search_teacher" class="search_teacher" placeholder=" Search Teacher">

            <div id="teacher_results">
                <table>
                    <thead>
                        <tr>
                            <th>NAME</th>
                            <th>MOBILE NO.</th>
                            <th>ID</th>
                            <th>ADDRESS</th>
                            <th>JOIN DATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($teacher_result) > 0) {
                            while ($row = mysqli_fetch_assoc($teacher_result)) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['mobile']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                echo "<td>" . htmlspecialchars(date("d M, Y", strtotime($row['join_date']))) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='no_result'>No teachers found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function toggleProfileMenu() {
            var profileMenu = document.getElementById('profileMenu');
            profileMenu.style.display = (profileMenu.style.display === "none" || profileMenu.style.display === "") ? "block" : "none";
        }

        function redirectToEditAdmin() {
            window.location.href = "edit_admin.php";
        }

        $(document).ready(function() {
            $("#search_teacher").keyup(function() {
                var searchTerm = $(this).val().trim();

                $.ajax({
                    url: "fetch_teacher.php",
                    method: "POST",
                    data: { search: searchTerm },
                    success: function(data) {
                        $("#teacher_results tbody").html(data);
                    }
                });
            });
        });
    </script>
</body>

</html>
