<html>

<head>
    <title>Set a new password</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            background-color: #2e2e2e;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .SetNew_password {
            background-color: #2c3f4f;
            max-width: 350px;
            max-height: 535px;
        }


        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 35px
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
    </style>
</head>

<body>
    <div>
        <div class="SetNew_password">
            <form class="Form">
                <div class="Heading">
                    <h2>Set A New Password</h2>
                </div>
                <div class="MessageForCode">
                    <p>Thank you for confirming ownership.Do set a password that you will remember.</p>
                </div>
                <div class="InputFeilds">
                    <div class="password_container">
                        <input type="Password" class="InputBox" placeholder="New Password" />
                        <img src="../Images/Disable_Eye.png" alt="" class="img_EnableEye">
                    </div>
                    <div class="password_container">
                        <input type="Password" class="InputBox" placeholder="Confirm Password" />
                        <img src="../Images/Disable_Eye.png" alt="" class="img_EnableEye">
                    </div>
                </div>
                <div class="SubmitButton">
                    <button class="btn_Submit"><a href="../Password/All_Done.php" class="btn_Submit">SUBMIT</a></button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>