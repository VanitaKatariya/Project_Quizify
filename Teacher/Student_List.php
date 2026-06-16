<?php
include '../config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        /* Main container takes full height */
        .Container {
            display: flex;
            height: 100vh; /* Ensures it takes the full screen */
            overflow: hidden;
        }

        /* Sidebar height fixed at 800px */
        .SideBar {
            height: 800px; /* Fixed height */
            overflow-y: auto; /* Enable scrolling if content exceeds */
            width: 240px; /* Adjust width if needed */
            background:  #000479; /* Example sidebar color */
            color: white;
            padding: 15px;
        }

        /* Content section is scrollable and fits within available space */
        .Content {
            flex-grow: 1; /* Takes up remaining space */
            display: flex;
            flex-direction: column;
            padding: 20px;
            min-height: 100vh;
            overflow-y: auto; /* Enables vertical scrolling */
        }

       /* Fix button and image sizes */
/* Profile Section Positioned at the Top-Right */
.profile {
    position: absolute;
    top: 10px; /* Adjust top spacing */
    right: 20px; /* Adjust right spacing */
    display: flex;
    align-items: center;
    gap: 10px; /* Adds space between buttons */
}

/* Dropdown Menu Positioning */
.dropdown {
    display: none;
    position: absolute;
    top: 55px; /* Adjust dropdown position */
    right: 0; 
    background: white;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    padding: 10px;
    border-radius: 8px;
    width: 150px;
    z-index: 1000;
}


.profile_Img img, .DownAero img {
    width: 30px; /* Set a fixed width for images */
    height: 30px; /* Set a fixed height */
    object-fit: contain; /* Ensures it fits properly */
    right: 0;
}

   

        .dropdown.show {
            display: block;
        }

        .dropdown a {
            display: block;
            padding: 8px 12px;
            text-decoration: none;
            color: black;
        }

        .dropdown a:hover {
            background: #f0f0f0;
        }

        .logout-btn {
            color: red;
            font-weight: bold;
        }

        /* Navigation Bar */
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .btn_Add_Teacher {
            color: white;
            background-color: #E7A811;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Search Bar */
        .search_container {
            width: 100%;
            margin-bottom: 10px;
        }

        .search_input {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        /* Table Container */
        .table-container {
            flex-grow: 1; /* Makes sure it expands properly */
            overflow-x: auto; /* Prevents horizontal overflow */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background: #000479;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .profile {
            display: flex;
            justify-content: end;
        }

        .profile_Img,
        .DownAero {
            background-color: transparent;
            border: none;
            height: 65px;
            width: 65px;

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
        <!-- Sidebar -->
        <div class="SideBar">
            <?php include 'SidePanel.php'; ?>
        </div>

        <!-- Content -->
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


<br> <br><br>
            <!-- Navigation Bar -->
            <div class="nav">
                <h1>Students List</h1>
                <!-- <button class="btn_Add_Teacher" onclick="window.location.href='#';">Create New Question</button> -->
            </div>

            <!-- Search Bar -->
            <div class="search_container">
                <input type="search" id="search_student" class="search_input" placeholder="Search Student">
            </div>

            <!-- Student Data Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>NAME</th>
                            <th>MOBILE NO.</th>
                            <th>UID</th>
                            <th>ADDRESS</th>
                            <th>POINT</th>
                        </tr>
                    </thead>
                    <tbody id="student_list">
                        <?php include 'fetch_students.php'; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

    // Live search function
    $("#search_student").keyup(function(){
        var searchTerm = $(this).val();

        $.ajax({
            url: "fetch_students.php",
            method: "POST",
            data: { search: searchTerm },
            success: function(data) {
                $("#student_list").html(data);
            }
        });
    });
});
</script>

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
