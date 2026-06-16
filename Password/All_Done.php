<html>

<head>
    <title>Go to SignIn</title>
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

        .AllDone_password {
            background-color: #2c3f4f;
            max-width: 350px;
            max-height: 535px;
        }

        .MessageForCode {
            color: white;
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
        <div class="AllDone_password">
            <form class="Form">
                <div class="Heading">
                    <h2>All Done!</h2>
                </div>
                <div class="MessageForCode">
                    <p>Your password has successfully been reset.</p>
                    <p>Feel free to login to your account now.</p>
                </div>
                <div class="SubmitButton">
                    <button class="btn_Submit"><a href="SignIn_Email.php" class="btn_Submit">BACK TO LOGIN</a></button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>