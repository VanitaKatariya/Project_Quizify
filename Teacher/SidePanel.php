<html>

<head>
    <title>Side Panel</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }

        .SidePanel {
            width: 240px;
            height: 800px;
            color: white;
            background: #000479;
        }

        .logoImg {
            height: 50px;
            object-fit: contain;
            padding: 40px 40px 40px 40px;
        }

        .links {
            margin-top: 100px;
            padding: 20px 20px 20px 20px;
        }

        .link_container {
            margin-bottom: 20px;
        }

        .Label_link {
            color: white;
            text-decoration: none;
        }

        .hr {
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div>
        <div class="SidePanel">
            <div class="navLogo">
                <img class="logoImg" src="../Images/DCSLOGO.png" alt="brand_logo" />
            </div>
            <div class="links">
                <div class="link_container">
                    <a href="../Teacher/Main_Dashboard.php" class="Label_link">Dashboard</a>
                    <hr class="hr">
                </div>
                <div class="link_container">
                    <a href="../Teacher/Student_List.php" class="Label_link">Students</a>
                    <hr class="hr">
                </div>
                <div class="link_container">
                    <a href="../Teacher/All_Questions.php" class="Label_link">All Questions</a>
                    <hr class="hr">
                </div>
                <div class="link_container">
                    <a href="../Teacher/Create_Question.php" class="Label_link">Create Question</a>
                    <hr class="hr">
                </div>
                <div class="link_container">
                    <a href="../Teacher/all_select_paper.php" class="Label_link">All Select Paper</a>
                    <hr class="hr">
                </div>
                <div class="link_container">
                    <a href="../Teacher/Setting_Page.php" class="Label_link">Settings</a>
                    <hr class="hr">
                </div>
            </div>
        </div>
    </div>

</body>

</html>