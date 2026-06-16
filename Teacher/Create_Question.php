<?php
include '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_table'])) {
    $table = $_POST['clear_table'];

    // Validate that the table exists in the allowed list
    $allowedTables = ['mcq_questions', 'fill_blank_questions', 'true_false_questions', 'questions', 'subject'];

    if (in_array($table, $allowedTables)) {
        $stmt = $pdo->prepare("DELETE FROM $table");
        $stmt->execute();
        echo "<script>alert('✅ $table cleared successfully!');</script>";
    } else {
        echo "<script>alert('❌ Invalid table selection!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Question Paper</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f4f4;
        }

        .container-main {
            display: flex;
            min-height: 100vh;
        }

        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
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

        .nav {
            text-align: center;
            margin-bottom: 20px;
        }

        .main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .setting_div {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            padding: 30px;
            text-align: center;
        }

        .heading_div {
            background-color: #000479;
            padding: 15px;
            border-radius: 8px;
        }

        .Heading h2 {
            color: white;
            margin: 0;
        }

        .upload-section {
    display: flex;
    justify-content: space-between; /* Space between both sections */
    align-items: center; /* Align vertically */
    width: 100%;
    max-width: 800px; /* Adjust max width */
    margin: 20px auto; /* Center align */
}

.upload-card {
    width: 48%; /* Equal width for both cards */
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
}


        .btn-upload, .btn-download {
            width: 100%;
            margin-top: 10px;
            background:  #E7A811;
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
    <div class="container-main">
        <div class="sidebar">
            <?php include 'SidePanel.php'; ?>
        </div>


        
        <div class="content">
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

            <div class="nav">
                <h1>QUESTION PAPER</h1>
                <hr>
            </div>

            <div class="main">
                <div class="setting_div">
                    <div class="heading_div">
                        <div class="Heading">
                            <h2>CREATE QUESTION PAPER / Download QUESTION PAPER</h2>
                        </div>
                    </div>
                    
                    <br><br>

                    <div class="upload-section">
    <!-- Left Side: Upload Section -->
    <div class="upload-card">
        <h4 class="text-center">MIX Questions Paper</h4>
        <form action="importall.php" method="POST" enctype="multipart/form-data">
            <input type="file" class="form-control" name="file" required>
            <button  type="submit" class="btn btn-dark btn-upload">Upload</button>
        </form>

        <div class="all-subject-container">
    <?php include 'all_subject.php'; ?>
</div>

<style>
    .all-subject-container {
        width: 100%; /* Ensures it takes full width */
        max-width: 800px; /* Adjust as needed */
        margin: 20px auto; /* Centers the content */
        padding: 20px;
        background: white;
        right:200px;
        
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }
</style>

    </div>

    <!-- Right Side: Question Paper Generation -->
    <div class="upload-card">
        <h4 class="text-center">Generate Question Paper</h4>
        <form class="Form" action="pdfpaper.php" method="POST">
            <button style=" background:  #E7A811;" class="btn btn-secondary" type="submit" name="num_questions" value="10">📂 10 Marks Question Paper</button> <br> <br>
            <button style=" background:  #E7A811;" class="btn btn-secondary" type="submit" name="num_questions" value="20">📂 20 Marks Question Paper</button> <br> <br>
            <button style=" background:  #E7A811;" class="btn btn-secondary" type="submit" name="num_questions" value="25">📂 25 Marks Question Paper</button> <br> <br>
            <button style=" background:  #E7A811;" class="btn btn-secondary" type="submit" name="num_questions" value="30">📂 30 Marks Question Paper</button>  
        </form>
    </div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
