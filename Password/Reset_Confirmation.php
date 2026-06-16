<html>

<head>
    <title>Reset Confirmation</title>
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

        .Reset_Confirmation {
            background-color: #2c3f4f;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 35px
        }

        .btn_Previous {
            background-color: transparent;
            border: transparent;
            color: white;
            text-decoration: none;
        }

        .Container {
            display: flex;
            align-items: center;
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
    <div>
        <div class="Reset_Confirmation">
            <form class="Form">
                <div class="Container">
                    <div class="Previous_Icon">
                        <button class="btn_Previous"><a href="#" class="btn_Previous"><</a></button>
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
                    <button class="btn_verify"><a href="../Password/Set_Password.php" class="btn_verify">VERIFY</a></button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>