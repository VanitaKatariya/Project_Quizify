<html>

<head>
    <title>Reset password</title>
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
            /* height: 35px;
            width: 35px; */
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


        .radio_container {
            display: grid;
        }

        .radio_PhoneContainer {
            margin-top: 12px;
        }

        .label {
            color: white;
        }

        .Phone_Container {
            margin-top: 12px;
        }

        .Country_Code {
            height: 40px;
            border-radius: 5px;
            padding: 5px;
            border: transparent;
            margin-bottom: 10px;
        }

        .Fill_PhoneNumber {
            height: 40px;
            border-radius: 5px;
            width: 211px;
            padding: 10px;
            border: transparent;
        }

        .btn_begin {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color: #2d9cdb;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 23px;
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
                                <button class="btn_Previous"><a class="btn_Previous"
                                        href="../Images/Previous_Icon.png"></a></button>
                            </div>
                            <div class="Heading">
                                <h2>Reset Password</h2>
                            </div>
                        </div>
                        <div class="MessageForCode">
                            <p>Select the email/phone used during account creation to proceed with recovery:</p>
                        </div>
                        <div class="Radio_container">
                            <div class="radio_PhoneContainer">
                                <input type="radio" id="phoneRadio" class="Phone_radio">
                                <label for="phoneRadio" class="label">Phone Number</label>
                            </div>
                        </div>
                        <div class="Phone_Container">
                            <select class="Country_Code" name="County_Code">
                                <option value="+91">+91</option>
                                <option value="+1">+1</option>
                                <option value="+44">+44</option>
                            </select>
                            <input type="tel" class="Fill_PhoneNumber" placeholder="Phone Number" required>
                        </div>
                        <div class="begin_btn">
                            <button class="btn_begin"><a href="../Admin/ResetConfirmation.php"
                                    class="btn_begin">BEGIN RECOVERY</a></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>