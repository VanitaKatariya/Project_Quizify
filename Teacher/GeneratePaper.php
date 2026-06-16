<html>

<head>
    <title>Generate Paper</title>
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

        .nav {
            margin-top: 60px;
            display: flex;
            align-items: center;
            justify-content: end;
        }

        .btn_Add_Teacher {
            color: white;
            background-color: #17c653;
            border: none;
            padding: 15px;
            border-radius: 5px;
        }

        .main {
            display: grid;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
        }

        .setting_div {
            max-width: 498px;
            max-height: 535px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            padding: 20px;

        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            /* padding: 35px */
        }

        .downloadPDF {
            padding: 10px;
            border: none;
            background-color: #27AE60;
            color: white;
            border-radius: 3px;
        }

        .heading {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .labels {
            display: grid;
            align-items: center;
            justify-content: center;
        }

        .tybca {
            margin-bottom: 5px;
        }

        .dateAndMarks {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .subject {
            display: flex;
            align-items: center;
            justify-content: center;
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
                <div class="profile_Img">
                    <button class="profile_Img"><img class="profile_Img" src="../Images/ProfileImage.png"></button>
                </div>
                <div class="DownAero">
                    <button class="DownAero"><img class="DownAero" src="../Images/DownAero.png" alt=""></button>
                </div>
            </div>
            <div class="nav">
                <button class="downloadPDF">Download PDF</button>
            </div>
            <div class="heading">
                <h2>QUESTION PAPER</h2>
            </div>
            <div class="main">
                <div class="setting_div">
                    <form class="Form">
                        <div class="labels">
                            <h3 class="tybca">TYBCA Question Paper</h3>
                            <div class="subject">
                                <label>Subject : </label>
                                <label> PHP</label>
                            </div>
                        </div>
                        <div class="dateAndMarks">
                            <label class="date">Date:20 Feb, 2025</label>
                            <label class="Marks">10 Marks</label>
                        </div>
                        <hr class="hr">
                        <div class="QuestionDiv">
                            <p class="Que">1. What does PHP stand for?</p>
                            <p class="Que">2. Which of the following is used to declare a variable in PHP?</p>
                            <p class="Que">3. Which of the following functions is used to check if a variable is set in
                                PHP?</p>
                            <p class="Que">4. What is the correct way to end a PHP block?</p>
                            <p class="Que">5. Which of the following is used to include a file in PHP?</p>
                            <p class="Que">6. What does $_GET represent in PHP?</p>
                            <p class="Que">7. How do you define a constant in PHP?</p>
                            <p class="Que">8. Which of the following is true about require in PHP?</p>
                            <p class="Que">9. How do you declare an array in PHP?</p>
                            <p class="Que">10. What is the purpose of mysqli_connect() function in PHP?</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>