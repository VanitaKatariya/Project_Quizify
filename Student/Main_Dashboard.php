
<?php
session_start(); // Start the session

include '../config/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    // If not logged in, redirect to the login page
    header("Location: student_login.php");
    exit();
}
?>

<html>

<head>
    <title>Home Page Of Student</title>
    <style>
       .container {
            display: flex;
        }

        .content {
            padding-top: 34px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            background: white;
            padding-left: 40px;
            padding-bottom: 146px;
        }

        .Language_Container {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .Language_Box {
           background-color: #000479;
            color: white;
            padding: 20px;
            border-radius: 7px;
            font-size: 15px;
            border: none;
            width: 300px;
            height: 150px;
        }

        hr {
            margin-bottom: 0px;
        }
    </style>
</head>

<body>
    <?php include 'Navbar.php'; ?>
    <div class="container">
        <?php include 'SidePanel.php'; ?>

        <div class="content">

            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">C Language</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">C is a fast and efficient programming language used for system
                                programming and developing operating systems, offering low-level hardware access.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">C++ Language</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">C++ is a powerful, object-oriented programming language used for
                                system and application development.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">Java Language</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">
                                Java is a versatile, object-oriented programming language used for building
                                platform-independent applications.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">Python Language</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">Python is a simple, versatile, and high-level programming language
                                ideal for various applications.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">PHP Language</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">PHP is a server-side scripting language designed for web
                                development.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">Asp.net Language</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">ASP.NET is a web framework for building dynamic web applications on
                                the .NET platform.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">Digital Marketing</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">
                                Digital marketing is the practice of promoting products or services online using digital
                                channels like social media, search engines, and email.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="Language_Container">
                <div class="Language_Box">
                    <div>
                        <h3 class="Language_label" for="Language">Cyber Security</h3>
                    </div>
                    <hr class="hr">
                    <div>
                        <div class="language_Des">
                            <p class="language_Des">Cyber security protects systems, networks, and data from digital
                                threats and attacks.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

</body>

</html>