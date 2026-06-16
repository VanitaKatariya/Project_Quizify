<html>

<head>
    <title>Reset Password</title>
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

        .Reset_Password {
            background-color: #2c3f4f;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 40px;
        }

        .btn_Previous {
            background-color: transparent;
            border: transparent;
            /* height: 35px;
            width: 35px; */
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


        .radio_container {
            display: grid;
        }

        .radio_PhoneContainer {
            margin-top: 12px;
        }

        .label {
            color: white;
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
            margin-top: 50px;
        }

        .InputBox {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
        }

        .InputFeilds {
            justify-content: center;
            align-items: center;
            display: grid;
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

        .Phone_Container,
        .Email_InputContainer {
            margin-top: 12px;
        }

        .Email_InputContainer,
        .Phone_Container {
            display: none;
        }
    </style>
</head>

<body>
    <div>
        <div class="Reset_Password">
            <form class="Form">
                <div class="Container">
                    <div class="Previous_Icon">
                        <button class="btn_Previous"><a href="#" class="btn_Previous"><</a></button>
                    </div>
                    <div class="Heading">
                        <h2>Reset Password</h2>
                    </div>
                </div>
                <div class="MessageForCode">
                    <p>Select the email/phone used during account creation to proceed with recovery:</p>
                </div>
                <div class="Radio_container">
                    <div class="radio_EmailContainer">
                        <input type="radio" id="emailRadio" class="Email_radio">
                        <label for="emailRadio" class="label">Email ID</label>
                    </div>
                    <div class="radio_PhoneContainer">
                        <input type="radio" id="phoneRadio" class="Phone_radio">
                        <label for="phoneRadio" class="label">Phone Number</label>
                    </div>
                </div>
                <div class="Email_InputContainer">
                    <input type="email" class="InputBox" placeholder="Email" />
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
                    <button class="btn_begin"><a href="../Password/Reset_Confirmation.php" class="btn_begin">BEGIN RECOVERY</a></button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Get references to the radio buttons, input containers
        const emailRadio = document.getElementById('emailRadio');
        const phoneRadio = document.getElementById('phoneRadio');
        const emailInputContainer = document.querySelector('.Email_InputContainer');
        const phoneInputContainer = document.querySelector('.Phone_Container');

        // Function to handle the display of input fields
        function toggleInputFields() {
            if (emailRadio.checked) {
                emailInputContainer.style.display = 'block'; // Show email input
                phoneInputContainer.style.display = 'none';  // Hide phone input
            } else if (phoneRadio.checked) {
                emailInputContainer.style.display = 'none';  // Hide email input
                phoneInputContainer.style.display = 'block'; // Show phone input
            }
        }

        // Add event listeners to both radio buttons
        emailRadio.addEventListener('change', toggleInputFields);
        phoneRadio.addEventListener('change', toggleInputFields);
    </script>
</body>

</html>