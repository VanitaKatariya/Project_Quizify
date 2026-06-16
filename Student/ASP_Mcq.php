<html>

<head>
    <title>Php MCQ Page</title>
    <style>
        .container {
            display: flex;
        }

        .language {
            padding-bottom: 35px;
            padding-top: 35px;
        }

        .btn {
            background-color: #2C3F4F;
            color: white;
            padding: 13px;
            border-radius: 7px;
            font-size: 15px;
            border: none;
            text-decoration: none;
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        input[type="radio"] {
            accent-color: #007bff;
            width: 18px;
            height: 18px;
        }

        label {
            cursor: pointer;
        }

        .Que_Container {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .Question {
            background-color: #2C3F4F;
            color: white;
            padding: 20px;
            border-radius: 7px;
            font-size: 15px;
            border: none;
            width: 300px;
            height: 185px;
        }

        .p_question {
            margin-top: 0;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal.show {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .Question {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .Question:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .Mcq_Popup {
            background-color: #2c3f4f;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            width: 90%;
            position: relative;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .title {
            color: white;
            margin: 0;
        }

        .IconOfClose {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        .IconOfClose img {
            width: 20px;
            height: 20px;
        }

        .hr {
            border-color: #3a4f62;
            margin: 15px 0;
        }

        .Submit {
            background-color: #858d92;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
        }

        .Submit:hover {
            background-color: #6c757d;
        }

        .note {
            color: #858d92;
            font-size: 0.9em;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <?php include 'Navbar.php'; ?>
    <div class="container">
        <?php include 'SidePanel.php'; ?>

        <div class="content">

            <div class="language">
                <div class="options_btn">
                    <button class="btn"><a href="ASP_Language.php" class="btn">MCQ</a></button>
                    <button class="btn"><a href="ASP_FillInBlanks.php" class="btn">Fill In the Blanks</a></button>
                    <button class="btn"><a href="ASP_TrueFalse.php" class="btn">True or False</a></button>
                </div>
            </div>
            <div class="Que_Container">

               

            </div>
        </div>
    </div>

    <!-- Add the modal container -->
    <div id="mcqModal" class="modal">
        <div class="Mcq_Popup">
            <!-- Modal content will be loaded here -->
        </div>
    </div>

    <script>
        function openMcqModal(questionElement) {
            const modal = document.getElementById('mcqModal');
            const modalContent = modal.querySelector('.Mcq_Popup');
            
            // Clone the question content
            const questionContent = questionElement.cloneNode(true);
            
            // Create the modal HTML
            modalContent.innerHTML = `
                <form class="Form">
                    <div class="heading">
                        <div>
                            <h3 class="title">MCQ Question</h3>
                        </div>
                        <div class="Close_Icon">
                            <button type="button" class="IconOfClose" onclick="closeMcqModal()">
                                <img class="IconOfClose" src="../Images/Close_Icon.png">
                            </button>
                        </div>
                    </div>
                    <div class="hr">
                        <hr class="hr">
                    </div>
                    <div class="question">
                        ${questionContent.innerHTML}
                    </div>
                    <div class="note">
                        <p class="note">NOTE: You Can Select Only Single Option</p>
                    </div>
                    <div class="btn_submit">
                        <button type="button" class="Submit" onclick="submitAnswer()">ANSWER THE QUESTION</button>
                    </div>
                </form>
            `;
            
            modal.classList.add('show');
        }

        function closeMcqModal() {
            const modal = document.getElementById('mcqModal');
            modal.classList.remove('show');
        }

        function submitAnswer() {
            // Add your answer submission logic here
            alert('Answer submitted!');
            closeMcqModal();
        }

        // Close modal if clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('mcqModal');
            if (event.target === modal) {
                closeMcqModal();
            }
        }
    </script>
</body>

</html>