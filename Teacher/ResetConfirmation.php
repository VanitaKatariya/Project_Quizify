<html>

<head>
    <title>Reset Confirmation</title>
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
            background-color: #2c3f4f;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 35px
        }

        .heading_div {
            display: flex;
            align-items: center;
        }


        .btn_Previous {
            background-color: transparent;
            border: transparent;
            color: white;
            text-decoration: none;
        }

        .Heading {
            align-items: center;
            display: flex;
            /* margin-left: 15px; */
            color: white;
        }

        .MessageForCode {
            color: white;
        }


        .InputFeilds {
            justify-content: center;
            align-items: center;
            display: grid;
            margin-top: 12px;
        }

        .InputBox {
            height: 40px;
            width: 276px;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
        }

        .codeContainer {
            margin-top: 10px;
        }

        .codeNotSend {
            color: white;
        }

        .resendCode {
            color: #2d9cdb;
            text-decoration: none;
        }

        .VerifyButton {
            align-items: center;
            justify-content: center;
            display: flex;
        }

        .btn_verify {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color: #2D9CDB;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 25px;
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
                        <div class="heading_div">
                            <div class="Previous_Icon">
                                <button class="btn_Previous"><a href="#" class="btn_Previous"></a></button>
                            </div>
                            <div class="Heading">
                                <h2>Reset Confirmation</h2>
                            </div>
                        </div>
                        <div class="MessageForCode">
                            <p>Please Enter the 6-digit code sent to your Phone Number, +91 7564367272.</p>
                            <p>The code is valid for the next 10 mins.</p>
                        </div>
                        <div class="InputFeilds">
                            <input type="digits" class="InputBox" placeholder="Enter Code Here">
                        </div>
                        <div class="codeContainer">
                            <span class="codeNotSend">Did not receive?</span>
                            <a href="#" class="resendCode">Resend code</a>
                        </div>
                        <div class="VerifyButton">
                            <button class="btn_verify"><a href="../Admin/SetANewPassword.php"
                                    class="btn_verify">VERIFY</a></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>