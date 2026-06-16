
<?php

// if (!isset($_SESSION['student_id'])) {
//     header("Location: student_login.php");
//     exit();
// }

// Fetch username from session
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <style>
   body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }

        .navbar {
            height: 60px;
            width: 100%;
            background-color: #000479;
            color: white;
        }

        .navDetails {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* padding: 23px; */
            padding-left: 30px;
            padding-right: 30px;
            height: 80px;
        }

        .navStart {
            display: flex;
            gap: 22px;
            align-items: center;
            justify-content: center;
        }

        .logoImg {
            height: 70px;
            object-fit: contain;
        }

        .search-bar {
            display: flex;
            align-items: center;
        }

        .search-bar input[type="Search"] {
            padding: 0.5rem;
            border: 1px solid;
            border-radius: 4px 0 0 4px;
            outline: none;
            background-color: #000479;
            border-color: #FFFFFF;
            width: 320px;
        }

        .search-bar button:hover {
            background-color: #444;
        }

        .navEnd {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .logoNotification {
            height: 25px;
            width: 25px;
            background-color: transparent;
            border: none;
        }

        .profile {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .img_profile {
            height: 30px;
            width: 30px;
            background-color: transparent;
            border: none;
        }

        .username {
            cursor: pointer;
            margin-left: 15px;
            font-size: 13px;
        }
        .downAero {
            height: 30px;
            width: 30px;
            background-color: transparent;
            border: none;
        }


        .Language_nav {
            height: 75px;
            background-color: #000479;
            color: white;
            align-items: center;
            /* justify-content: center; */
            display: flex;
            gap: 35px;
            padding-top: 12px;
            padding-left: 50px;
        }

        .language_links {
            color: white;
            text-decoration: none;
        }

        .sidebar {
            /* height: 100%; */
            width: 40%;
            color: white;
            padding: 34px;
        }

        .Heading {
            font-size: 22px;
        }
    </style>
</head>

<body>
    <div>
        <!-- Navbar -->
        <div class="navbar">
            <div class="navDetails">
                <div class="navStart">
                    <div class="navLogo">
                        <img class="logoImg" src="../Images/DCSLOGO.png" alt="Brand Logo">
                    </div>
                    <div class="search-bar">
                        <input type="search" id="globalSearch" placeholder="Search..." onkeyup="searchFunction()">
                    </div>
                </div>

                <div class="navEnd">
                    <div class="marks">
                        <!-- <label class="outOf">50</label>
                        <label class="symbol">/</label>
                        <label class="total">100</label> -->
                    </div>
                    <div class="notification_img">
                        <button class="logoNotification">
                            <a href="Notification.php">
                                <img class="logoNotification" src="../Images/Notification.png" alt="Notifications">
                            </a>
                        </button>
                    </div>
                    <div class="line">|</div>
                    <div class="profile">
                        <button class="img_profile">
                            <a href="../Student/SettingPage.php">
                                <img class="img_profile" src="../Images/ProfileImage.png" alt="Profile">
                            </a>
                        </button>
                        <button id="arrowBtn" class="downAero">
    <img class="downAero" src="../Images/downAero.png" alt="Menu">
</button>

<div id="dropdownMenu" class="dropdown">
    <a href="#">👤 <?php echo htmlspecialchars($username); ?></a> <!-- Display Username -->
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
</div>

 <!-- JavaScript -->
 <script>
            document.getElementById("arrowBtn").addEventListener("click", function(event) {
                var dropdown = document.getElementById("dropdownMenu");
                dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
                event.stopPropagation();
            });

            document.addEventListener("click", function(event) {
                var dropdown = document.getElementById("dropdownMenu");
                if (!document.getElementById("arrowBtn").contains(event.target)) {
                    dropdown.style.display = "none";
                }
            });
        </script>

<style>
    .downAero {
        background: none;
        border: none;
        cursor: pointer;
    }

    .dropdown {
        display: none;
        position: absolute;
        background: white;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
        padding: 10px;
        min-width: 150px;
        right: 10px;
    }

    .dropdown a {
        display: block;
        text-decoration: none;
        padding: 8px;
        color: black;
        font-size: 14px;
    }

    .dropdown a:hover {
        background: #f4f4f4;
    }
</style>

                    </div>
                </div>
            </div>
        </div>

        <!-- Language Navigation -->
        <div class="Language_nav">
            <a href="Main_Dashboard.php" class="language_links">All</a>
            <a href="C_Language.php" class="language_links">C</a>
            <a href="C+_Language.php" class="language_links">C++</a>
            <a href="java_Language.php" class="language_links">Java</a>
            <a href="python_Language.php" class="language_links">Python</a>
            <a href="PHP_Language.php" class="language_links">PHP</a>
            <a href="ASP_Language.php" class="language_links">ASP.NET</a>
            <a href="DM_Language.php" class="language_links">Digital Marketing</a>
            <a href="CS_Language.php" class="language_links">Cyber Security</a>
        </div>
    </div>

    <!-- JavaScript for Search Function -->
    <script>
        function searchFunction() {
            let input = document.getElementById("globalSearch").value.toLowerCase();
            let searchItems = document.querySelectorAll(".searchable-item");

            searchItems.forEach(function(item) {
                let text = item.innerText.toLowerCase();
                if (text.includes(input)) {
                    item.style.display = "flex";  // Show matched items
                } else {
                    item.style.display = "none";  // Hide unmatched items
                }
            });
        }
    </script>
</body>

</html>
