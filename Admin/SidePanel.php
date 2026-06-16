<html>

<head>
    <title>Side Panel Of Admin</title>
    <style>
        body {
            margin: 0px;
            padding: 0px;
            font-family: sans-serif;
        }

        .SidePanel {
            background: #000479;
            height: 1000px;
            width: 270px;
        }

        .Logo_Quizify {
            height: 50px;
            padding: 55px;
        }

        .links {
            padding: 30px;
            margin-top: 70px;
        }

        .link_Container {
            margin-top: 20px;
        }

        .link {
            text-decoration: none;
            color: white;
            font-family: sans-serif;
        }

        .hr {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div>
        <div class="SidePanel">
            <div class="logo">
                <img src="../Images/DCSLOGO.png" class="Logo_Quizify">
            </div>
            <div class="links">
                <div class="link_Container">
                    <a class="link" href="../Admin/Main_Dashboard.php">Dashboard</a>
                    <hr class="hr">
                </div>
                <div class="link_Container">
                    <a class="link" href="../Admin/Teacher_List.php">Teacher</a>
                    <hr class="hr">
                </div>
                <div class="link_Container">
                    <a class="link" href="../Admin/Student_List.php">Student</a>
                    <hr class="hr">
                </div>
                <div class="link_Container">
                    <a class="link" href="../Admin/Setting_Page.php">Settings</a>
                    <hr class="hr">
                </div>
            </div>
        </div>
    </div>
</body>

</html>