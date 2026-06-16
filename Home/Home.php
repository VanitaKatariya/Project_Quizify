<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        .navbar {
            background-color: #000479;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .Logo_Quizify {
            height: 90px; 
            width: auto;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .Logo_Quizify:hover {
            transform: scale(1.05);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-links a:hover {
            background-color: #3a4f62;
        }

        /* Dropdown Styles */
        .dropdown {
            position: relative;
        }

        .dropdown > a {
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 160px;
            top: 100%; /* Directly below the parent link */
            left: 0;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            overflow: hidden;
            z-index: 1;
        }

        .dropdown-content a {
            display: block;
            padding: 10px 15px;
            color: black;
            text-decoration: none;
            background-color: white;
            border-bottom: 1px solid #ddd;
            transition: background-color 0.3s;
        }

        .dropdown-content a:last-child {
            border-bottom: none;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        /* Ensure dropdown stays open when hovering */
        .dropdown:hover .dropdown-content {
            display: block;
        }


        /* Hero Section */
        .hero {
            background-color: #000479;
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #ccc;
        }

        .cta-button {
            background-color: #27AE60;
            color: white;
            padding: 1rem 2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .cta-button:hover {
            background-color: #219a52;
        }

        /* Features Section */
        .features {
            padding: 4rem 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card img {
            width: 64px;
            height: 64px;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            margin-bottom: 1rem;
            color: #2C3F4F;
        }

        .feature-card p {
            color: #666;
        }

        /* Footer */
        .footer {
            background-color: #2C3F4F;
            color: white;
            padding: 2rem;
            text-align: center;
            margin-top: 4rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1rem;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        /* About Section */
        .about-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .about-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .about-header h1 {
            color: #2C3F4F;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-text {
            color: #444;
            line-height: 1.6;
        }

        .about-text h2 {
            color: #2C3F4F;
            margin-bottom: 1rem;
        }

        .about-text p {
            margin-bottom: 1.5rem;
        }

        .about-image {
            text-align: center;
        }

        .about-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Team Section */
        .team-section {
            background-color: #fff;
            padding: 4rem 2rem;
            text-align: center;
        }

        .team-section h2 {
            color: #2C3F4F;
            margin-bottom: 2rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-member {
            padding: 2rem;
            border-radius: 10px;
            background-color: #f8f9fa;
            transition: transform 0.3s;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        /* Footer */
        .footer {
            /* background-color: #000479; */
            color: white;
            padding: 2rem;
            text-align: center;
            margin-top: 4rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1rem;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<nav class="navbar">
<div class="logo">
<img src="../images/DCSLOGO.png" class="Logo_Quizify" alt="Quizify Logo" >
    </a>
</div>
    <div class="nav-links">
        <a href="#">Home</a>

        <!-- Dropdown Menu -->
        <div class="dropdown">
            <a href="#">SignUp</a>
            <div class="dropdown-content">
                <a href="../Student/student_signup.php">Student</a>
                <a href="../Teacher/teacher_signup.php">Teacher</a>s
            </div>
        </div> <!-- Closing div added here -->

        <!-- Dropdown Menu -->
        <div class="dropdown">
            <a href="#">Login</a>
            <div class="dropdown-content">
                <a href="../Admin/admin_Login.php">Admin</a>
                <a href="../Student/student_login.php">Student</a>
                <a href="../Teacher/teacher_login.php">Teacher</a>
            </div>
        </div>
    </div>
</nav>


<section class="hero">
    <h1>Enhance Your Learning Journey</h1>
    <p>Practice questions, track your progress, and improve your skills with our comprehensive learning platform.</p>
    <a href="javascript:void(0);" class="cta-button" id="ctaButton">Get Started</a>
</section>

<!-- Modal Structure -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <center>
        <h2>Choose an option</h2>
        <button style="background-color: #E7A811;"; onclick="window.location.href='./Student/student_signup.php';"> Student Sign-Up</button>
        <button style="background-color: #E7A811;"; onclick="window.location.href='./Teacher/teacher_signup.php';">Teacher Sign-Up</button>
        <button style="background-color: #E7A811;"; onclick="window.location.href='./Student/student_login.php';">Student Login</button>
        <button style="background-color: #E7A811;"; onclick="window.location.href='./Teacher/teacher_login.php';">Teacher Login</button>
        <button style="background-color: #E7A811;"; onclick="window.location.href='../Admin/admin_Login.php';">Admin Login</button>
    </center>
    </div>
</div>

<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        padding-top: 60px;
    }
    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }
    button {
    padding: 10px;
    margin: 5px;
    cursor: pointer;
    background-color: rgb(39, 25, 230);
    color: white; /* Text color */
    font-size: 16px; /* Text size */
    border: none;
    border-radius: 5px; /* Optional: rounded corners */
    transition: background-color 0.3s, transform 0.3s; /* Smooth transition on hover */
}

button:hover {
    background-color: rgb(56, 218, 77); /* Darker color on hover */
    transform: scale(1.05); /* Slight scale effect on hover */
}

</style>

<script>
    document.getElementById('ctaButton').addEventListener('click', function() {
        // Display the modal when button is clicked
        document.getElementById('myModal').style.display = "block";
    });

    // To close the modal when clicked outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('myModal')) {
            document.getElementById('myModal').style.display = "none";
        }
    }
</script>

    <section class="about-section">
        <div class="about-header">
            <h1>About LearnQuest</h1>
            <p>Empowering students through interactive learning experiences</p>
        </div>
        
        <div class="about-content">
            <div class="about-text">
                <h2>Our Mission</h2>
                <p>At LearnQuest, we believe in making learning accessible, engaging, and effective. Our platform is designed to help students master various subjects through interactive question formats including MCQs, Fill in the Blanks, and True/False questions.</p>
                
                <h2>Why Choose Us?</h2>
                <p>• Comprehensive question bank covering multiple subjects</p>
                <p>• Interactive learning experience</p>
                <p>• Progress tracking and performance analytics</p>
                <p>• Expert-verified content</p>
                <p>• Regular updates and new content</p>
            </div>
            <div class="about-image">
                <img src="https://jewelzdesignstudio.com/wp-content/uploads/2017/12/best-graphic-design.jpg" alt="Learning Platform">
            </div>
        </div>
    </section>

    
    <section class="features">
        <div class="feature-card">
            <h3>MCQ Questions</h3>
            <p>Practice with our extensive collection of multiple-choice questions across various topics.</p>
        </div>
        <div class="feature-card">
            <h3>Fill in the Blanks</h3>
            <p>Test your knowledge with fill-in-the-blank questions designed to enhance understanding.</p>
        </div>
        <div class="feature-card">
            <h3>True/False Questions</h3>
            <p>Quick and effective way to test your conceptual understanding of topics.</p>
        </div>
    </section>
    
    <section class="team-section">
        <h2>Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <h3>Prutha Katrodiya</h3>
                <p>UI/UX Designer</p>
            </div>
            <div class="team-member">
                <h3>Nensy Kanpariya</h3>
                <p>Frontend Developer</p>
            </div>
            <div class="team-member">
            <h3>Jensi Kapadiya</h3>
                <p>Backend Developer</p>
            </div>
        </div>
    </section>
    <footer class="footer">
        <div class="footer-links">
            <a href="about.html">About Us</a>
            <a href="contact.html">Contact</a>
            <a href="privacy.html">Privacy Policy</a>
            <a href="terms.html">Terms of Service</a>
        </div>
        <p>&copy; 2024 LearnQuest. All rights reserved.</p>
    </footer>
</body>
</html>