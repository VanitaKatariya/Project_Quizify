<html>

<head>
    <title>All Done</title>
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
            justify-content: space-between;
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
            margin-top: 95px;
        }

        .setting_div {
            background: #000479;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 35px;
            background: #000479;
        }


        .Heading {
            align-items: center;
            display: flex;
            /* margin-left: 15px; */
            color: white;
            justify-content: center;
        }

        .MessageForCode {
            color: white;
        }

        .InputFeilds {
            justify-content: center;
            align-items: center;
            display: grid;
            margin-top: 30px;
        }

        .password_container {
            display: flex;
            position: relative;
        }

        .InputBox {
            height: 40px;
            width: 278px;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
        }

        .img_EnableEye {
            height: 25px;
            width: 25px;
            position: absolute;
            right: 0;
            margin-top: 7px;
            margin-right: 10px;
        }

        .SubmitButton {
            align-items: center;
            justify-content: center;
            display: flex;
        }

        .btn_Submit {
            height: 40px;
            width: 278px;
            border-radius: 5px;
            padding: 10px;
            background-color: #2d9cdb;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 25px;
        }

        .logo_div {
            display: grid;
            align-items: center;
            justify-content: center;
            margin-top: 50px;
        }

        .logo {
            height: 60px;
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
                <h1 class="lblTeacherlist">Settings</h1>
            </div>
            <div class="main">
                <div class="setting_div">
                    <form class="Form">
                        <div class="Heading">
                            <h2>All Done!</h2>
                        </div>
                        <div class="MessageForCode">
                            <p>Your Password has successfully been reset.</p>
                            <p> Feel free to login to your account now..</p>
                        </div>
                        <div class="logo_div">
                            <img class="logo" src="../Images/DCSLOGO.png" alt="">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>