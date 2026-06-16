-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 05, 2025 at 02:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quizify`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact_number` varchar(15) DEFAULT NULL,
  `role` enum('superadmin','admin') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_results`
--

CREATE TABLE `exam_results` (
  `id` int(11) NOT NULL,
  `student_username` varchar(50) DEFAULT NULL,
  `student_name` varchar(100) DEFAULT NULL,
  `question_id` int(11) DEFAULT NULL,
  `student_answer` text DEFAULT NULL,
  `correct_answer` text DEFAULT NULL,
  `marks_obtained` int(11) DEFAULT NULL,
  `exam_date` datetime DEFAULT NULL,
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fill_blank_questions`
--

CREATE TABLE `fill_blank_questions` (
  `id` int(11) NOT NULL,
  `marks` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `user_answer` text DEFAULT NULL,
  `correct_answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mcq_questions`
--

CREATE TABLE `mcq_questions` (
  `id` int(11) NOT NULL,
  `marks` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mcq_questions`
--

INSERT INTO `mcq_questions` (`id`, `marks`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`) VALUES
(363, 1, 'What is the correct extension of a C program file?', '.c', '.cpp', '.java', '.py', 'A'),
(364, 1, 'Which keyword is used to declare a variable in C?', 'var', 'int', 'let', 'define', 'B'),
(365, 1, 'Which function is used to print output in C?', 'printf()', 'print()', 'cout <<', 'println()', 'A'),
(366, 1, 'What will be the output of `printf(\"%d\", 5+3);`?', '5', '8', '53', 'Error', 'B'),
(367, 1, 'Which operator is used to get the memory address of a variable in C?', '&', '*', '%', '#', 'A'),
(368, 1, 'Which of the following is a loop in C?', 'if-else', 'while', 'switch', 'goto', 'B'),
(369, 1, 'What is the default return type of the `main()` function in C?', 'void', 'char', 'int', 'float', 'C'),
(370, 1, 'Which header file is required for using `malloc()` in C?', 'stdlib.h', 'stdio.h', 'string.h', 'math.h', 'A'),
(371, 1, 'How can you declare a constant in C?', 'const int x = 5;', 'int x = constant 5;', '#define x 5', 'Both A and C', 'D'),
(372, 1, 'Which of the following is used for dynamic memory allocation in C?', 'alloc()', 'malloc()', 'new', 'create()', 'B');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `question_type` enum('MCQ','Fill in the Blanks','True/False') NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) DEFAULT NULL,
  `option_b` varchar(255) DEFAULT NULL,
  `option_c` varchar(255) DEFAULT NULL,
  `option_d` varchar(255) DEFAULT NULL,
  `correct_option` varchar(255) NOT NULL,
  `marks` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('PUBLISHED','PENDING') DEFAULT 'PENDING',
  `subject` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question_type`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`, `created_at`, `status`, `subject`) VALUES
(561, 'MCQ', 'Which of the following is the default file extension for ASP.NET MVC?', '.cshtml', '.html', '.vbhtml', '.aspx', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(562, 'MCQ', 'Which method is used to handle HTTP requests in ASP.NET MVC?', 'HttpRequest()', 'HttpResponse()', 'ActionResult()', 'RequestMethod()', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(563, 'MCQ', 'What is the default file extension for ASP.NET Web Forms?', '.aspx', '.cshtml', '.html', '.vbhtml', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(564, 'MCQ', 'How do you declare a session in ASP.NET?', 'Session[\"variableName\"] = value;', 'Session.Add(\"variableName\", value);', 'Session.Set(\"variableName\", value);', 'Both A and B', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(565, 'MCQ', 'What is the purpose of `Global.asax` in ASP.NET?', 'Handle global application events', 'Handle session events', 'Define global variables', 'Both A and B', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(566, 'MCQ', 'Which of the following is used to manage authentication in ASP.NET?', 'FormsAuthentication', 'WindowsAuthentication', 'BasicAuthentication', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(567, 'MCQ', 'Which of the following is the default routing convention in ASP.NET MVC?', 'controller/action/id', 'action/controller/id', 'controller/id/action', 'action/id/controller', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(568, 'MCQ', 'How do you declare a controller in ASP.NET MVC?', 'public class Controller : ControllerBase', 'public class MyController : Controller', 'controller public MyController{}', 'controller MyController()', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(569, 'MCQ', 'Which of the following is used to validate a model in ASP.NET MVC?', 'ModelState.IsValid', 'ValidateModel()', 'ModelValidator()', 'IsValid()', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(570, 'MCQ', 'Which of the following can be used to send an email in ASP.NET?', 'MailMessage', 'SmtpClient', 'Both A and B', 'None of the above', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(571, 'MCQ', 'What is the purpose of `Web.config` in ASP.NET?', 'Configure database connections', 'Configure authentication settings', 'Define application settings', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(572, 'MCQ', 'Which of the following can be used for AJAX calls in ASP.NET?', 'jQuery', 'ASP.NET AJAX Toolkit', 'AjaxControlToolkit', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'ASP.NET'),
(573, 'MCQ', 'What does SEO stand for?', 'Search Engine Optimization', 'Social Engine Optimization', 'Search Engine Operation', 'Search Optimization Engine', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(574, 'MCQ', 'Which of the following is the goal of SEM?', 'Increase website traffic', 'Increase website design', 'Increase email sign-ups', 'Increase website security', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(575, 'MCQ', 'What is the key benefit of using Google Analytics?', 'Track website traffic', 'Improve search engine rankings', 'Design a website', 'Increase website security', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(576, 'MCQ', 'Which of the following is a paid advertising platform?', 'Google Ads', 'Facebook Ads', 'Both A and B', 'Organic Search', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(577, 'MCQ', 'Which of the following is a content marketing strategy?', 'Blogging', 'Email marketing', 'Social media marketing', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(578, 'MCQ', 'What is the purpose of a landing page?', 'To provide contact information', 'To capture leads', 'To increase website speed', 'To offer customer support', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(579, 'MCQ', 'What is the primary metric for measuring the success of an email marketing campaign?', 'Open Rate', 'Click-through Rate', 'Conversion Rate', 'Bounce Rate', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(580, 'MCQ', 'Which of the following is used to measure the performance of social media campaigns?', 'Reach', 'Engagement', 'Click-through Rate', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(581, 'MCQ', 'What is the main purpose of PPC advertising?', 'To optimize search results', 'To drive traffic to a website', 'To create blog content', 'To increase followers on social media', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(582, 'MCQ', 'Which of the following can help improve organic search rankings?', 'Backlinks', 'Keyword optimization', 'High-quality content', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(583, 'MCQ', 'What does the term “CTR” stand for in digital marketing?', 'Click-through Rate', 'Conversion Traffic Rate', 'Customer Testimonial Review', 'Content Traffic Report', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(584, 'MCQ', 'Which social media platform is best for B2B marketing?', 'Facebook', 'LinkedIn', 'Instagram', 'Twitter', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(585, 'MCQ', 'What is the purpose of remarketing in digital advertising?', 'To increase visibility', 'To target users who have previously interacted with your brand', 'To generate new customers', 'To create social media ads', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(586, 'MCQ', 'Which of the following is the most important component of a digital marketing strategy?', 'Paid ads', 'Content', 'Audience targeting', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(587, 'MCQ', 'Which of the following is NOT an example of inbound marketing?', 'Blogging', 'Social media marketing', 'Cold calling', 'SEO', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Digital Marketing'),
(588, 'MCQ', 'What does the term ‘phishing’ refer to in cybersecurity?', 'A method of protecting data', 'A method of gaining unauthorized access', 'A type of virus', 'A social engineering attack to steal information', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(589, 'MCQ', 'Which of the following is used to protect data transmission over the internet?', 'HTTP', 'FTP', 'SSL/TLS', 'VPN', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(590, 'MCQ', 'What is a firewall used for in cybersecurity?', 'To block all incoming traffic', 'To filter and monitor network traffic', 'To encrypt communication', 'To identify vulnerabilities', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(591, 'MCQ', 'Which of the following is a form of malware?', 'Ransomware', 'Phishing', 'Man-in-the-middle attack', 'All of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(592, 'MCQ', 'Which of the following is the first step in protecting an organization from cyber threats?', 'Install antivirus software', 'Educate employees', 'Conduct penetration testing', 'Set up a firewall', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(593, 'MCQ', 'What does the acronym VPN stand for in cybersecurity?', 'Virtual Public Network', 'Virtual Private Network', 'Verified Private Network', 'Verified Public Network', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(594, 'MCQ', 'Which of the following is a method used in social engineering attacks?', 'Phishing', 'Keylogging', 'Ransomware', 'Denial of Service', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(595, 'MCQ', 'What does the term ‘zero-day attack’ refer to?', 'An attack exploiting a previously unknown vulnerability', 'An attack that takes place after the attack is detected', 'An attack using a delayed trigger', 'An attack involving denial of service', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(596, 'MCQ', 'What is the primary purpose of encryption in cybersecurity?', 'To hide the identity of the attacker', 'To protect data from unauthorized access', 'To track user activity', 'To prevent attacks from external networks', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(597, 'MCQ', 'Which of the following is the best practice for securing a password?', 'Use simple, easy-to-remember passwords', 'Use long, complex passwords with special characters', 'Share your password with trusted individuals', 'Use the same password for multiple accounts', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(598, 'MCQ', 'What is a DDoS attack?', 'Distributed denial-of-service', 'Distributed database system', 'Direct denial of service', 'Data-driven operational system', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(599, 'MCQ', 'What is the purpose of two-factor authentication (2FA)?', 'To provide additional security to an account', 'To prevent phishing attacks', 'To encrypt data in transit', 'To block malicious software', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(600, 'MCQ', 'What does ‘SQL injection’ refer to in cybersecurity?', 'Injecting malicious SQL queries into a database to exploit vulnerabilities', 'Stealing login credentials', 'Sending fake data to databases', 'A type of phishing attack', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(601, 'MCQ', 'What does ‘endpoint security’ focus on?', 'Securing data storage devices', 'Protecting mobile and desktop devices from cyber threats', 'Securing network traffic', 'Protecting user passwords', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(602, 'MCQ', 'What is the purpose of a honeypot in cybersecurity?', 'To attract and trap attackers', 'To encrypt data', 'To detect phishing attempts', 'To block harmful traffic', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(603, 'MCQ', 'What is the size of an int in C?', '2 bytes', '4 bytes', '8 bytes', 'Depends on system', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(604, 'MCQ', 'What is the default value of a static variable in C?', '0', 'NULL', 'undefined', 'garbage value', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(605, 'MCQ', 'Which function is used to dynamically allocate memory in C?', 'malloc', 'calloc', 'realloc', 'free', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(606, 'MCQ', 'Which header file is required to use the printf() function in C?', 'stdio.h', 'stdlib.h', 'math.h', 'string.h', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(607, 'MCQ', 'Which operator is used to access members of a structure in C?', '.', '->', '!', '*', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(608, 'MCQ', 'What is the range of short data type in C?', '-32,768 to 32,767', '-32768 to 32767', '-2147483648 to 2147483647', 'None of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(609, 'MCQ', 'What is the correct syntax to declare an array in C?', 'int arr[];', 'int[] arr;', 'arr int[];', 'array int[];', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(610, 'MCQ', 'What is the purpose of the break statement in C?', 'Exit from loop', 'Skip the current iteration', 'Go back to the start of loop', 'None of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(611, 'MCQ', 'What is the size of an integer in C for a 64-bit system?', '2 bytes', '4 bytes', '8 bytes', '16 bytes', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(612, 'MCQ', 'Which function is used to get input from the user in C?', 'scanf()', 'getchar()', 'input()', 'read()', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(613, 'MCQ', 'What is the purpose of the return statement in a function in C?', 'To exit from the function', 'To print output', 'To declare a variable', 'None of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(614, 'MCQ', 'Which of the following is a valid variable name in C?', '_variable', '123variable', 'variable name', 'void', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(615, 'MCQ', 'Which operator is used to compare two values in C?', '0', '0', '>', '<', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(616, 'MCQ', 'Which of the following is not a looping structure in C?', 'for', 'while', 'repeat', 'do-while', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(617, 'MCQ', 'What is the correct syntax to include a user-defined header file in C?', '#include \'file.h\'', '#include <file.h>', '#include file.h', '#include file', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C'),
(618, 'MCQ', 'Which of the following is the correct syntax for a constructor in C++?', 'Classname() {}', 'Constructor() {}', 'Class::Constructor() {}', 'Classname{} {}', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(619, 'MCQ', 'Which of the following is used to initialize a class in C++?', 'Constructor', 'Destructor', 'Initialization List', 'Member Function', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(620, 'MCQ', 'Which operator is used for dynamic memory allocation in C++?', 'malloc', 'calloc', 'new', 'alloc', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(621, 'MCQ', 'Which of the following is the default access modifier for members of a class in C++?', 'public', 'private', 'protected', 'none', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(622, 'MCQ', 'Which feature of C++ provides the capability to extend a class?', 'Inheritance', 'Abstraction', 'Encapsulation', 'Polymorphism', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(623, 'MCQ', 'Which of the following is not a valid operator in C++?', '+', '-', '0', '++', '0', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(624, 'MCQ', 'What is the correct way to declare a function pointer in C++?', 'int* ptr()', 'int* ptr', 'void (*ptr)(int)', 'void ptr()', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(625, 'MCQ', 'Which method is used to return an object from a function in C++?', 'return object', 'return type', 'return this', 'return class', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(626, 'MCQ', 'Which of the following is a type of polymorphism in C++?', 'Compile-time polymorphism', 'Run-time polymorphism', 'Both', 'None', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(627, 'MCQ', 'Which of the following is used to destroy an object in C++?', 'delete', 'destroy', 'free', 'freeobject', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(628, 'MCQ', 'What is the size of a C++ class object with no data members?', '0 bytes', '1 byte', '4 bytes', 'None of the above', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(629, 'MCQ', 'Which C++ feature is used to achieve data hiding?', 'Abstraction', 'Encapsulation', 'Inheritance', 'Polymorphism', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(630, 'MCQ', 'What is the purpose of the \'virtual\' keyword in C++?', 'To declare a destructor', 'To define a class', 'To allow method overriding', 'None', 'C', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(631, 'MCQ', 'Which type of inheritance is supported by C++?', 'Single inheritance', 'Multiple inheritance', 'Multilevel inheritance', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'C++'),
(632, 'MCQ', 'Which of the following is not a valid data type in Java?', 'int', 'float', 'double', 'string', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(633, 'MCQ', 'Which keyword is used to define a class in Java?', 'class', 'def', 'function', 'class_name', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(634, 'MCQ', 'Which of these is a method of the String class in Java?', 'length()', 'size()', 'count()', 'all of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(635, 'MCQ', 'Which of the following is used for exception handling in Java?', 'try', 'catch', 'finally', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(636, 'MCQ', 'Which of these is not a Java access modifier?', 'public', 'private', 'protected', 'default', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(637, 'MCQ', 'What is the default value of a boolean variable in Java?', 'true', 'false', 'null', '0', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(638, 'MCQ', 'Which method is used to start a thread in Java?', 'start()', 'run()', 'init()', 'new()', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(639, 'MCQ', 'Which class is used to read input from the user in Java?', 'Scanner', 'InputStream', 'BufferedReader', 'All of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(640, 'MCQ', 'What is the base class for all exceptions in Java?', 'Exception', 'Throwable', 'Error', 'Object', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(641, 'MCQ', 'Which of the following is used to make a class abstract in Java?', 'abstract', 'class', 'interface', 'void', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(642, 'MCQ', 'Which method in Java is used to compare two strings?', 'equals()', 'compare()', '0', 'None', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(643, 'MCQ', 'Which of the following is used to define a constant in Java?', 'const', 'final', 'static', 'constant', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(644, 'MCQ', 'What is the default size of a char in Java?', '1 byte', '2 bytes', '4 bytes', '8 bytes', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(645, 'MCQ', 'Which of these is used to create a new thread in Java?', 'Thread.run()', 'new Thread()', 'Thread.create()', 'startThread()', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(646, 'MCQ', 'Which of the following is used for multithreading in Java?', 'Thread', 'Runnable', 'Executor', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Java'),
(647, 'MCQ', 'What is the primary purpose of a firewall?', 'Prevent unauthorized access', 'Block spam emails', 'Enhance system speed', 'Monitor network traffic', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(648, 'MCQ', 'What does VPN stand for?', 'Virtual Private Network', 'Variable Private Network', 'Virtual Public Network', 'Very Private Network', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(649, 'MCQ', 'Which is not an example of a malware?', 'Antivirus', 'Virus', 'Trojan', 'Spyware', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(650, 'MCQ', 'Which encryption algorithm is widely used?', 'AES', 'RSA', 'SHA', 'MD5', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(651, 'MCQ', 'What does a DDoS attack stand for?', 'Distributed Denial of Service', 'Distributed Data of Service', 'Denial of Service', 'Dynamic Denial of Service', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(652, 'MCQ', 'Which of the following is an important part of cybersecurity?', 'Authentication', 'Authorization', 'Encryption', 'All of the above', 'D', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(653, 'MCQ', 'What does the term \'Phishing\' refer to?', 'A type of malware', 'Fake email attempting to steal personal information', 'A software vulnerability', 'None of the above', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(654, 'MCQ', 'What is a zero-day attack?', 'An attack exploiting a vulnerability that has no patch', 'An attack after a patch has been released', 'An attack targeting a zero-day software', 'A type of firewall attack', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(655, 'MCQ', 'Which of the following is a two-factor authentication method?', 'Password and pin', 'Password and SMS code', 'Password and captcha', 'None of the above', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(656, 'MCQ', 'What is the best way to secure a password?', 'Use a long, complex password', 'Use your birthdate', 'Use the same password for all accounts', 'Use easily memorable passwords', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(657, 'MCQ', 'What is the primary goal of penetration testing?', 'To break into a system', 'To find vulnerabilities and fix them', 'To hack into a network', 'To bypass firewalls', 'B', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(658, 'MCQ', 'What is encryption?', 'The process of making data unreadable to unauthorized users', 'The process of breaking into a system', 'The process of deleting sensitive information', 'None of the above', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(659, 'MCQ', 'Which of the following is a type of social engineering attack?', 'Phishing', 'SQL Injection', 'Denial of Service', 'Buffer Overflow', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(660, 'MCQ', 'What is the main purpose of an IDS (Intrusion Detection System)?', 'Detect unauthorized access', 'Prevent unauthorized access', 'Monitor system health', 'Block DDoS attacks', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(661, 'MCQ', 'Which protocol is used for secure web browsing?', 'HTTPS', 'HTTP', 'FTP', 'SMTP', 'A', 1, '2025-02-26 09:36:33', 'PUBLISHED', 'Cyber Security'),
(662, 'MCQ', 'What is the size of an int in C?', '2 bytes', '4 bytes', '8 bytes', 'Depends on system', 'D', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(663, 'MCQ', 'What is the default value of a static variable in C?', '0', 'NULL', 'undefined', 'garbage value', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(664, 'MCQ', 'Which function is used to dynamically allocate memory in C?', 'malloc', 'calloc', 'realloc', 'free', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(665, 'MCQ', 'Which header file is required to use the printf() function in C?', 'stdio.h', 'stdlib.h', 'math.h', 'string.h', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(666, 'MCQ', 'Which operator is used to access members of a structure in C?', '.', '->', '!', '*', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(667, 'MCQ', 'What is the range of short data type in C?', '-32,768 to 32,767', '-32768 to 32767', '-2147483648 to 2147483647', 'None of the above', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(668, 'MCQ', 'What is the correct syntax to declare an array in C?', 'int arr[];', 'int[] arr;', 'arr int[];', 'array int[];', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(669, 'MCQ', 'What is the purpose of the break statement in C?', 'Exit from loop', 'Skip the current iteration', 'Go back to the start of loop', 'None of the above', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(670, 'MCQ', 'What is the size of an integer in C for a 64-bit system?', '2 bytes', '4 bytes', '8 bytes', '16 bytes', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(671, 'MCQ', 'Which function is used to get input from the user in C?', 'scanf()', 'getchar()', 'input()', 'read()', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(672, 'MCQ', 'What is the purpose of the return statement in a function in C?', 'To exit from the function', 'To print output', 'To declare a variable', 'None of the above', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(673, 'MCQ', 'Which of the following is a valid variable name in C?', '_variable', '123variable', 'variable name', 'void', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(674, 'MCQ', 'Which operator is used to compare two values in C?', '0', '0', '>', '<', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(675, 'MCQ', 'Which of the following is not a looping structure in C?', 'for', 'while', 'repeat', 'do-while', 'C', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(676, 'MCQ', 'What is the correct syntax to include a user-defined header file in C?', '#include \'file.h\'', '#include <file.h>', '#include file.h', '#include file', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C'),
(677, 'MCQ', 'Which of the following is the correct syntax for a constructor in C++?', 'Classname() {}', 'Constructor() {}', 'Class::Constructor() {}', 'Classname{} {}', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(678, 'MCQ', 'Which of the following is used to initialize a class in C++?', 'Constructor', 'Destructor', 'Initialization List', 'Member Function', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(679, 'MCQ', 'Which operator is used for dynamic memory allocation in C++?', 'malloc', 'calloc', 'new', 'alloc', 'C', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(680, 'MCQ', 'Which of the following is the default access modifier for members of a class in C++?', 'public', 'private', 'protected', 'none', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(681, 'MCQ', 'Which feature of C++ provides the capability to extend a class?', 'Inheritance', 'Abstraction', 'Encapsulation', 'Polymorphism', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(682, 'MCQ', 'Which of the following is not a valid operator in C++?', '+', '-', '0', '++', '0', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(683, 'MCQ', 'What is the correct way to declare a function pointer in C++?', 'int* ptr()', 'int* ptr', 'void (*ptr)(int)', 'void ptr()', 'C', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(684, 'MCQ', 'Which method is used to return an object from a function in C++?', 'return object', 'return type', 'return this', 'return class', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(685, 'MCQ', 'Which of the following is a type of polymorphism in C++?', 'Compile-time polymorphism', 'Run-time polymorphism', 'Both', 'None', 'C', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(686, 'MCQ', 'Which of the following is used to destroy an object in C++?', 'delete', 'destroy', 'free', 'freeobject', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(687, 'MCQ', 'What is the size of a C++ class object with no data members?', '0 bytes', '1 byte', '4 bytes', 'None of the above', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(688, 'MCQ', 'Which C++ feature is used to achieve data hiding?', 'Abstraction', 'Encapsulation', 'Inheritance', 'Polymorphism', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(689, 'MCQ', 'What is the purpose of the \'virtual\' keyword in C++?', 'To declare a destructor', 'To define a class', 'To allow method overriding', 'None', 'C', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(690, 'MCQ', 'Which type of inheritance is supported by C++?', 'Single inheritance', 'Multiple inheritance', 'Multilevel inheritance', 'All of the above', 'D', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'C++'),
(691, 'MCQ', 'Which of the following is not a valid data type in Java?', 'int', 'float', 'double', 'string', 'D', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(692, 'MCQ', 'Which keyword is used to define a class in Java?', 'class', 'def', 'function', 'class_name', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(693, 'MCQ', 'Which of these is a method of the String class in Java?', 'length()', 'size()', 'count()', 'all of the above', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(694, 'MCQ', 'Which of the following is used for exception handling in Java?', 'try', 'catch', 'finally', 'All of the above', 'D', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(695, 'MCQ', 'Which of these is not a Java access modifier?', 'public', 'private', 'protected', 'default', 'D', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(696, 'MCQ', 'What is the default value of a boolean variable in Java?', 'true', 'false', 'null', '0', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(697, 'MCQ', 'Which method is used to start a thread in Java?', 'start()', 'run()', 'init()', 'new()', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(698, 'MCQ', 'Which class is used to read input from the user in Java?', 'Scanner', 'InputStream', 'BufferedReader', 'All of the above', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(699, 'Fill in the Blanks', 'What is the base class for all exceptions in Java?', 'Exception', 'Throwable', 'Error', 'Object', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(700, 'MCQ', 'Which of the following is used to make a class abstract in Java?', 'abstract', 'class', 'interface', 'void', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(701, 'MCQ', 'Which method in Java is used to compare two strings?', 'equals()', 'compare()', '0', 'None', 'A', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(702, 'MCQ', 'Which of the following is used to define a constant in Java?', 'const', 'final', 'static', 'constant', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(703, 'MCQ', 'What is the default size of a char in Java?', '1 byte', '2 bytes', '4 bytes', '8 bytes', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(704, 'MCQ', 'Which of these is used to create a new thread in Java?', 'Thread.run()', 'new Thread()', 'Thread.create()', 'startThread()', 'B', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(705, 'MCQ', 'Which of the following is used for multithreading in Java?', 'Thread', 'Runnable', 'Executor', 'All of the above', 'D', 1, '2025-02-26 09:36:38', 'PUBLISHED', 'Java'),
(706, 'MCQ', 'What is the primary purpose of a firewall?', 'Prevent unauthorized access', 'Block spam emails', 'Enhance system speed', 'Monitor network traffic', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(707, 'MCQ', 'What does VPN stand for?', 'Virtual Private Network', 'Variable Private Network', 'Virtual Public Network', 'Very Private Network', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(708, 'MCQ', 'Which is not an example of a malware?', 'Antivirus', 'Virus', 'Trojan', 'Spyware', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(709, 'MCQ', 'Which encryption algorithm is widely used?', 'AES', 'RSA', 'SHA', 'MD5', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(710, 'MCQ', 'What does a DDoS attack stand for?', 'Distributed Denial of Service', 'Distributed Data of Service', 'Denial of Service', 'Dynamic Denial of Service', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(711, 'MCQ', 'Which of the following is an important part of cybersecurity?', 'Authentication', 'Authorization', 'Encryption', 'All of the above', 'D', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(712, 'MCQ', 'What does the term \'Phishing\' refer to?', 'A type of malware', 'Fake email attempting to steal personal information', 'A software vulnerability', 'None of the above', 'B', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(713, 'MCQ', 'What is a zero-day attack?', 'An attack exploiting a vulnerability that has no patch', 'An attack after a patch has been released', 'An attack targeting a zero-day software', 'A type of firewall attack', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(714, 'MCQ', 'Which of the following is a two-factor authentication method?', 'Password and pin', 'Password and SMS code', 'Password and captcha', 'None of the above', 'B', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(715, 'MCQ', 'What is the best way to secure a password?', 'Use a long, complex password', 'Use your birthdate', 'Use the same password for all accounts', 'Use easily memorable passwords', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(716, 'MCQ', 'What is the primary goal of penetration testing?', 'To break into a system', 'To find vulnerabilities and fix them', 'To hack into a network', 'To bypass firewalls', 'B', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(717, 'MCQ', 'What is encryption?', 'The process of making data unreadable to unauthorized users', 'The process of breaking into a system', 'The process of deleting sensitive information', 'None of the above', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(718, 'MCQ', 'Which of the following is a type of social engineering attack?', 'Phishing', 'SQL Injection', 'Denial of Service', 'Buffer Overflow', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(719, 'MCQ', 'What is the main purpose of an IDS (Intrusion Detection System)?', 'Detect unauthorized access', 'Prevent unauthorized access', 'Monitor system health', 'Block DDoS attacks', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(720, 'MCQ', 'Which protocol is used for secure web browsing?', 'HTTPS', 'HTTP', 'FTP', 'SMTP', 'A', 1, '2025-02-26 09:36:43', 'PUBLISHED', 'Cyber Security'),
(721, 'MCQ', 'What is the size of an int in C?', '2 bytes', '4 bytes', '8 bytes', 'Depends on system', 'D', 1, '2025-02-26 13:34:06', 'PUBLISHED', 'C'),
(722, 'MCQ', 'What is the default value of a static variable in C?', '0', 'NULL', 'undefined', 'garbage value', 'A', 1, '2025-02-26 13:34:06', 'PUBLISHED', 'C'),
(723, 'MCQ', 'Which function is used to dynamically allocate memory in C?', 'malloc', 'calloc', 'realloc', 'free', 'A', 1, '2025-02-26 13:34:06', 'PUBLISHED', 'C'),
(724, 'MCQ', 'Which header file is required to use the printf() function in C?', 'stdio.h', 'stdlib.h', 'math.h', 'string.h', 'A', 1, '2025-02-26 13:34:07', 'PUBLISHED', 'C'),
(725, 'MCQ', 'Which operator is used to access members of a structure in C?', '.', '->', '!', '*', 'B', 1, '2025-02-26 13:34:07', 'PUBLISHED', 'C'),
(726, 'MCQ', 'What is the range of short data type in C?', '-32,768 to 32,767', '-32768 to 32767', '-2147483648 to 2147483647', 'None of the above', 'A', 1, '2025-02-26 13:34:08', 'PUBLISHED', 'C'),
(727, 'MCQ', 'What is the correct syntax to declare an array in C?', 'int arr[];', 'int[] arr;', 'arr int[];', 'array int[];', 'A', 1, '2025-02-26 13:34:09', 'PUBLISHED', 'C'),
(728, 'MCQ', 'What is the purpose of the break statement in C?', 'Exit from loop', 'Skip the current iteration', 'Go back to the start of loop', 'None of the above', 'A', 1, '2025-02-26 13:34:10', 'PUBLISHED', 'C'),
(729, 'MCQ', 'What is the size of an integer in C for a 64-bit system?', '2 bytes', '4 bytes', '8 bytes', '16 bytes', 'B', 1, '2025-02-26 13:34:11', 'PUBLISHED', 'C'),
(730, 'MCQ', 'Which function is used to get input from the user in C?', 'scanf()', 'getchar()', 'input()', 'read()', 'A', 1, '2025-02-26 13:34:11', 'PUBLISHED', 'C'),
(731, 'MCQ', 'What is the purpose of the return statement in a function in C?', 'To exit from the function', 'To print output', 'To declare a variable', 'None of the above', 'A', 1, '2025-02-26 13:34:11', 'PUBLISHED', 'C'),
(732, 'MCQ', 'Which of the following is a valid variable name in C?', '_variable', '123variable', 'variable name', 'void', 'A', 1, '2025-02-26 13:34:11', 'PUBLISHED', 'C'),
(733, 'MCQ', 'Which operator is used to compare two values in C?', '0', '0', '>', '<', 'B', 1, '2025-02-26 13:34:12', 'PUBLISHED', 'C'),
(734, 'MCQ', 'Which of the following is not a looping structure in C?', 'for', 'while', 'repeat', 'do-while', 'C', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C'),
(735, 'MCQ', 'What is the correct syntax to include a user-defined header file in C?', '#include \'file.h\'', '#include <file.h>', '#include file.h', '#include file', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C'),
(736, 'MCQ', 'Which of the following is the correct syntax for a constructor in C++?', 'Classname() {}', 'Constructor() {}', 'Class::Constructor() {}', 'Classname{} {}', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(737, 'MCQ', 'Which of the following is used to initialize a class in C++?', 'Constructor', 'Destructor', 'Initialization List', 'Member Function', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(738, 'MCQ', 'Which operator is used for dynamic memory allocation in C++?', 'malloc', 'calloc', 'new', 'alloc', 'C', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(739, 'MCQ', 'Which of the following is the default access modifier for members of a class in C++?', 'public', 'private', 'protected', 'none', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(740, 'MCQ', 'Which feature of C++ provides the capability to extend a class?', 'Inheritance', 'Abstraction', 'Encapsulation', 'Polymorphism', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(741, 'MCQ', 'Which of the following is not a valid operator in C++?', '+', '-', '0', '++', '0', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(742, 'MCQ', 'What is the correct way to declare a function pointer in C++?', 'int* ptr()', 'int* ptr', 'void (*ptr)(int)', 'void ptr()', 'C', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(743, 'MCQ', 'Which method is used to return an object from a function in C++?', 'return object', 'return type', 'return this', 'return class', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(744, 'MCQ', 'Which of the following is a type of polymorphism in C++?', 'Compile-time polymorphism', 'Run-time polymorphism', 'Both', 'None', 'C', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(745, 'MCQ', 'Which of the following is used to destroy an object in C++?', 'delete', 'destroy', 'free', 'freeobject', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(746, 'MCQ', 'What is the size of a C++ class object with no data members?', '0 bytes', '1 byte', '4 bytes', 'None of the above', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(747, 'MCQ', 'Which C++ feature is used to achieve data hiding?', 'Abstraction', 'Encapsulation', 'Inheritance', 'Polymorphism', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(748, 'MCQ', 'What is the purpose of the \'virtual\' keyword in C++?', 'To declare a destructor', 'To define a class', 'To allow method overriding', 'None', 'C', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(749, 'MCQ', 'Which type of inheritance is supported by C++?', 'Single inheritance', 'Multiple inheritance', 'Multilevel inheritance', 'All of the above', 'D', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'C++'),
(750, 'MCQ', 'Which of the following is not a valid data type in Java?', 'int', 'float', 'double', 'string', 'D', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(751, 'MCQ', 'Which keyword is used to define a class in Java?', 'class', 'def', 'function', 'class_name', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(752, 'MCQ', 'Which of these is a method of the String class in Java?', 'length()', 'size()', 'count()', 'all of the above', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(753, 'MCQ', 'Which of the following is used for exception handling in Java?', 'try', 'catch', 'finally', 'All of the above', 'D', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(754, 'MCQ', 'Which of these is not a Java access modifier?', 'public', 'private', 'protected', 'default', 'D', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(755, 'MCQ', 'What is the default value of a boolean variable in Java?', 'true', 'false', 'null', '0', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(756, 'MCQ', 'Which method is used to start a thread in Java?', 'start()', 'run()', 'init()', 'new()', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(757, 'MCQ', 'Which class is used to read input from the user in Java?', 'Scanner', 'InputStream', 'BufferedReader', 'All of the above', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(758, 'MCQ', 'What is the base class for all exceptions in Java?', 'Exception', 'Throwable', 'Error', 'Object', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(759, 'MCQ', 'Which of the following is used to make a class abstract in Java?', 'abstract', 'class', 'interface', 'void', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(760, 'MCQ', 'Which method in Java is used to compare two strings?', 'equals()', 'compare()', '0', 'None', 'A', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(761, 'MCQ', 'Which of the following is used to define a constant in Java?', 'const', 'final', 'static', 'constant', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(762, 'MCQ', 'What is the default size of a char in Java?', '1 byte', '2 bytes', '4 bytes', '8 bytes', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(763, 'MCQ', 'Which of these is used to create a new thread in Java?', 'Thread.run()', 'new Thread()', 'Thread.create()', 'startThread()', 'B', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(764, 'MCQ', 'Which of the following is used for multithreading in Java?', 'Thread', 'Runnable', 'Executor', 'All of the above', 'D', 1, '2025-02-26 13:34:13', 'PUBLISHED', 'Java'),
(765, 'MCQ', 'What is the primary purpose of a firewall?', 'Prevent unauthorized access', 'Block spam emails', 'Enhance system speed', 'Monitor network traffic', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(766, 'MCQ', 'What does VPN stand for?', 'Virtual Private Network', 'Variable Private Network', 'Virtual Public Network', 'Very Private Network', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(767, 'MCQ', 'Which is not an example of a malware?', 'Antivirus', 'Virus', 'Trojan', 'Spyware', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(768, 'MCQ', 'Which encryption algorithm is widely used?', 'AES', 'RSA', 'SHA', 'MD5', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(769, 'MCQ', 'What does a DDoS attack stand for?', 'Distributed Denial of Service', 'Distributed Data of Service', 'Denial of Service', 'Dynamic Denial of Service', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(770, 'MCQ', 'Which of the following is an important part of cybersecurity?', 'Authentication', 'Authorization', 'Encryption', 'All of the above', 'D', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(771, 'MCQ', 'What does the term \'Phishing\' refer to?', 'A type of malware', 'Fake email attempting to steal personal information', 'A software vulnerability', 'None of the above', 'B', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(772, 'MCQ', 'What is a zero-day attack?', 'An attack exploiting a vulnerability that has no patch', 'An attack after a patch has been released', 'An attack targeting a zero-day software', 'A type of firewall attack', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(773, 'MCQ', 'Which of the following is a two-factor authentication method?', 'Password and pin', 'Password and SMS code', 'Password and captcha', 'None of the above', 'B', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(774, 'MCQ', 'What is the best way to secure a password?', 'Use a long, complex password', 'Use your birthdate', 'Use the same password for all accounts', 'Use easily memorable passwords', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(775, 'MCQ', 'What is the primary goal of penetration testing?', 'To break into a system', 'To find vulnerabilities and fix them', 'To hack into a network', 'To bypass firewalls', 'B', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(776, 'MCQ', 'What is encryption?', 'The process of making data unreadable to unauthorized users', 'The process of breaking into a system', 'The process of deleting sensitive information', 'None of the above', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(777, 'MCQ', 'Which of the following is a type of social engineering attack?', 'Phishing', 'SQL Injection', 'Denial of Service', 'Buffer Overflow', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(778, 'MCQ', 'What is the main purpose of an IDS (Intrusion Detection System)?', 'Detect unauthorized access', 'Prevent unauthorized access', 'Monitor system health', 'Block DDoS attacks', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(779, 'MCQ', 'Which protocol is used for secure web browsing?', 'HTTPS', 'HTTP', 'FTP', 'SMTP', 'A', 1, '2025-02-26 13:34:20', 'PUBLISHED', 'Cyber Security'),
(780, 'True/False', 'Java is a statically typed programming language.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(781, 'True/False', 'Java supports multiple inheritance through classes.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(782, 'True/False', 'The \'final\' keyword in Java is used to define constants.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(783, 'True/False', 'Java uses pointers for memory management.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(784, 'True/False', 'JVM stands for Java Virtual Machine.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(785, 'True/False', 'Java supports operator overloading.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(786, 'True/False', 'Java code needs to be compiled before execution.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(787, 'True/False', '\'break\' can be used to exit a loop in Java.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(788, 'True/False', 'Java does not support method overloading.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(789, 'True/False', 'Java allows the use of goto statements.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Java'),
(790, 'True/False', 'Python is an interpreted language.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(791, 'True/False', 'Python uses indentation to define code blocks.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(792, 'True/False', 'Python supports multiple inheritance.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(793, 'True/False', 'Python does not support lambda functions.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(794, 'True/False', 'Python variables need explicit declaration before use.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(795, 'True/False', 'Lists and tuples are the same in Python.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(796, 'True/False', 'Python is case-sensitive.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(797, 'True/False', 'Dictionaries in Python store data as key-value pairs.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(798, 'True/False', 'Python does not support exception handling.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(799, 'True/False', 'Python was developed by Guido van Rossum.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'Python'),
(800, 'True/False', 'PHP stands for Hypertext Preprocessor.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(801, 'True/False', 'PHP is a server-side scripting language.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(802, 'True/False', 'PHP scripts are executed on the client-side.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(803, 'True/False', 'PHP variables start with the \'$\' symbol.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(804, 'True/False', 'PHP supports both procedural and object-oriented programming.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(805, 'True/False', 'PHP cannot connect to databases like MySQL.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(806, 'True/False', 'In PHP, \'echo\' and \'print\' can be used to output text.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(807, 'True/False', 'PHP does not support sessions.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(808, 'True/False', 'PHP files typically have a \'.php\' extension.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(809, 'True/False', 'PHP cannot handle file uploads.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'PHP'),
(810, 'True/False', 'ASP.NET is a framework developed by Microsoft.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(811, 'True/False', 'ASP.NET supports both web forms and MVC architecture.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(812, 'True/False', 'ASP.NET applications cannot be written in C#.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(813, 'True/False', 'ViewState is used to maintain state in ASP.NET Web Forms.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(814, 'True/False', 'ASP.NET is an open-source framework.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(815, 'True/False', 'ASP.NET Core is cross-platform.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(816, 'True/False', 'Razor is a syntax used in ASP.NET MVC.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:28', 'PUBLISHED', 'ASP.NET'),
(817, 'True/False', 'ASP.NET does not support RESTful APIs.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'ASP.NET'),
(818, 'True/False', 'Session management is possible in ASP.NET.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'ASP.NET'),
(819, 'True/False', 'ASP.NET cannot be used to create web applications.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'ASP.NET'),
(820, 'True/False', 'SEO stands for Search Engine Optimization.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(821, 'True/False', 'Email marketing is a part of digital marketing.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(822, 'True/False', 'Google Ads is a form of pay-per-click advertising.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(823, 'True/False', 'Social media marketing is not part of digital marketing.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing');
INSERT INTO `questions` (`id`, `question_type`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`, `created_at`, `status`, `subject`) VALUES
(824, 'True/False', 'Content marketing involves creating valuable content.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(825, 'True/False', 'Affiliate marketing is unrelated to digital marketing.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(826, 'True/False', 'SEO does not impact website rankings on Google.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(827, 'True/False', 'Influencer marketing is a digital marketing strategy.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(828, 'True/False', 'Google Analytics helps track website traffic.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(829, 'True/False', 'Paid advertising is the only form of digital marketing.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Digital Marketing'),
(830, 'True/False', 'Phishing is a type of cyber attack.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(831, 'True/False', 'A firewall helps protect a network from unauthorized access.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(832, 'True/False', 'Two-factor authentication (2FA) enhances security.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(833, 'True/False', 'A strong password should be at least 3 characters long.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(834, 'True/False', 'Antivirus software is used to detect and remove malware.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(835, 'True/False', 'Social engineering attacks involve tricking users.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(836, 'True/False', 'A VPN enhances online privacy and security.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(837, 'True/False', 'HTTPS is more secure than HTTP.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(838, 'True/False', 'SQL Injection is a type of cyber attack.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(839, 'True/False', 'Cybersecurity is only important for large corporations.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'Cyber Security'),
(840, 'True/False', 'C is a compiled language.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(841, 'True/False', 'C supports function overloading.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(842, 'True/False', 'C uses garbage collection for memory management.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(843, 'True/False', 'The \'printf\' function is used for output in C.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(844, 'True/False', 'C is an object-oriented programming language.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(845, 'True/False', 'The \'main\' function is optional in C programs.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(846, 'True/False', 'C arrays have a dynamic size by default.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(847, 'True/False', 'C does not support pointers.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(848, 'True/False', 'C can be used for system programming.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(849, 'True/False', 'The \'break\' statement is used to exit loops in C.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C'),
(850, 'True/False', 'C++ supports both procedural and object-oriented programming.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(851, 'True/False', 'C++ does not support operator overloading.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(852, 'True/False', 'C++ allows multiple inheritance.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(853, 'True/False', 'A class in C++ is a user-defined data type.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(854, 'True/False', 'C++ uses the \'new\' keyword for memory allocation.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(855, 'True/False', 'The \'delete\' keyword is used to deallocate memory in C++.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(856, 'True/False', 'C++ does not support exception handling.', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(857, 'True/False', 'The \'public\' access modifier allows members to be accessed anywhere.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(858, 'True/False', 'C++ does not have a standard template library (STL).', 'True', 'False', '', '', 'False', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(859, 'True/False', 'A destructor in C++ is called when an object is destroyed.', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:29', 'PUBLISHED', 'C++'),
(860, 'True/False', 'C allows multiple inheritance.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(861, 'True/False', 'C has pointers.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(862, 'True/False', 'C does not support object-oriented programming.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(863, 'True/False', 'C is a high-level language.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(864, 'True/False', 'C supports function overloading.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(865, 'True/False', 'C supports recursion.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(866, 'True/False', 'C uses garbage collection.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(867, 'True/False', 'C has a built-in string type.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(868, 'True/False', 'C code can run on both Windows and Linux.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(869, 'True/False', 'C has an object-oriented paradigm.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C'),
(870, 'True/False', 'C++ supports multiple inheritance.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(871, 'True/False', 'C++ does not support operator overloading.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(872, 'True/False', 'C++ is a superset of C.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(873, 'True/False', 'C++ is not object-oriented.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(874, 'True/False', 'C++ supports templates.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(875, 'True/False', 'C++ has a garbage collector.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(876, 'True/False', 'C++ supports polymorphism.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(877, 'True/False', 'C++ is used in web development.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(878, 'True/False', 'C++ is slower than C.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(879, 'True/False', 'C++ allows function overloading.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'C++'),
(880, 'True/False', 'Java supports multiple inheritance.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(881, 'True/False', 'Java is a platform-independent language.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(882, 'True/False', 'Java does not support memory management.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(883, 'True/False', 'Java uses pointers.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(884, 'True/False', 'Java has an automatic garbage collection system.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(885, 'True/False', 'Java allows operator overloading.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(886, 'True/False', 'Java supports multithreading.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(887, 'True/False', 'Java code runs directly on the hardware.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(888, 'True/False', 'Java supports functional programming.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(889, 'True/False', 'Java is case-sensitive.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Java'),
(890, 'True/False', 'Python is a compiled language.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(891, 'True/False', 'Python supports multiple programming paradigms.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(892, 'True/False', 'Python has a built-in garbage collector.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(893, 'True/False', 'Python does not support object-oriented programming.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(894, 'True/False', 'Python uses indentation to define blocks.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(895, 'True/False', 'Python is dynamically typed.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(896, 'True/False', 'Python supports multithreading.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(897, 'True/False', 'Python does not support lambda functions.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(898, 'True/False', 'Python has built-in support for GUI development.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(899, 'True/False', 'Python is slower than C.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Python'),
(900, 'True/False', 'PHP is mainly used for web development.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(901, 'True/False', 'PHP can be embedded into HTML.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(902, 'True/False', 'PHP does not support object-oriented programming.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(903, 'True/False', 'PHP code runs on the client-side.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(904, 'True/False', 'PHP is a scripting language.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(905, 'True/False', 'PHP supports type hinting.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(906, 'True/False', 'PHP is a case-sensitive language.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(907, 'True/False', 'PHP can be used for both backend and frontend development.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(908, 'True/False', 'PHP does not support exceptions.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(909, 'True/False', 'PHP can interact with databases like MySQL.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'PHP'),
(910, 'True/False', 'ASP.NET is used for building web applications.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(911, 'True/False', 'ASP.NET supports both web forms and MVC.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(912, 'True/False', 'ASP.NET is only used for backend development.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(913, 'True/False', 'ASP.NET uses JavaScript for scripting.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(914, 'True/False', 'ASP.NET supports Web API development.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(915, 'True/False', 'ASP.NET does not support unit testing.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(916, 'True/False', 'ASP.NET is a free framework.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(917, 'True/False', 'ASP.NET is platform-dependent.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(918, 'True/False', 'ASP.NET supports mobile development.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(919, 'True/False', 'ASP.NET code is run on the client-side.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'ASP.NET'),
(920, 'True/False', 'Digital marketing only includes paid advertisements.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(921, 'True/False', 'SEO is an essential part of digital marketing.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(922, 'True/False', 'Email marketing is obsolete.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(923, 'True/False', 'Content marketing is used to build brand awareness.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(924, 'True/False', 'Digital marketing does not involve social media.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(925, 'True/False', 'PPC stands for pay-per-click.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(926, 'True/False', 'Influencer marketing is not part of digital marketing.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(927, 'True/False', 'SEO helps to improve search engine rankings.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(928, 'True/False', 'Affiliate marketing is a type of digital marketing.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(929, 'True/False', 'Social media platforms are only useful for customer support.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Digital Marketing'),
(930, 'True/False', 'Cybersecurity is only about protecting computers.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(931, 'True/False', 'Encryption is used to protect sensitive data.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(932, 'True/False', 'Firewall is a tool used to protect networks.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(933, 'True/False', 'Phishing is a type of cyber attack.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(934, 'True/False', 'Cybersecurity is not relevant for small businesses.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(935, 'True/False', 'Antivirus software protects against all types of cyber threats.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(936, 'True/False', 'Two-factor authentication improves account security.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(937, 'True/False', 'A VPN ensures complete anonymity online.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(938, 'True/False', 'Ransomware is a type of malware that holds data hostage.', 'True', 'False', '', '', 'A', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(939, 'True/False', 'Cybersecurity does not involve human behavior.', 'True', 'False', '', '', 'B', 1, '2025-02-26 13:34:39', 'PUBLISHED', 'Cyber Security'),
(940, 'Fill in the Blanks', 'In C, the size of an int is ______.', '2 bytes', '4 bytes', '8 bytes', 'Depends on system', 'Depends on system', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C'),
(941, 'Fill in the Blanks', 'In C, a function that does not return any value is declared with ______.', 'void', 'int', 'char', 'float', 'void', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C'),
(942, 'Fill in the Blanks', 'In C, the header file that contains the function prototype for printf is ______.', 'stdio.h', 'stdlib.h', 'conio.h', 'math.h', 'stdio.h', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C'),
(943, 'Fill in the Blanks', 'In C, the break statement is used to ______.', 'exit from a loop', 'skip a loop', 'continue a loop', 'None of the above', 'exit from a loop', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C'),
(944, 'Fill in the Blanks', 'In C, which keyword is used to define a constant value? ______.', 'define', 'const', 'static', 'constant', 'const', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C'),
(945, 'Fill in the Blanks', 'In C++, a class is a ______.', 'function', 'module', 'blueprint', 'variable', 'blueprint', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C++'),
(946, 'Fill in the Blanks', 'In C++, a virtual function can be overridden in ______.', 'the base class', 'the derived class', 'both', 'none', 'the derived class', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C++'),
(947, 'Fill in the Blanks', 'In C++, a constructor is called when ______.', 'an object is destroyed', 'an object is created', 'a function is called', 'none', 'an object is created', 1, '2025-02-26 13:34:50', 'PUBLISHED', 'C++'),
(948, 'Fill in the Blanks', 'In C++, the keyword ______ is used to allocate memory dynamically.', 'malloc', 'alloc', 'new', 'malloc_new', 'new', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'C++'),
(949, 'Fill in the Blanks', 'In C++, a static variable maintains its value between function calls, true or ______.', 'false', 'true', 'undefined', 'none', 'true', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'C++'),
(950, 'Fill in the Blanks', 'In Java, the main method signature is written as ______.', 'public void main(String args[])', 'public static void main(String args[])', 'private void main(String args[])', 'public static main(String args[])', 'public static void main(String args[])', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Java'),
(951, 'Fill in the Blanks', 'In Java, a class can have ______ constructor(s).', 'one', 'multiple', 'none', 'two', 'multiple', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Java'),
(952, 'Fill in the Blanks', 'In Java, a ______ is used to handle exceptions.', 'try-catch block', 'if-else block', 'switch case', 'for loop', 'try-catch block', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Java'),
(953, 'Fill in the Blanks', 'In Java, to create an object of a class, the keyword ______ is used.', 'new', 'create', 'class', 'object', 'new', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Java'),
(954, 'Fill in the Blanks', 'In Java, the keyword ______ is used to inherit a class.', 'implements', 'extends', 'inherites', 'inherits', 'extends', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Java'),
(955, 'Fill in the Blanks', 'In Python, the keyword ______ is used to define a function.', 'def', 'function', 'fun', 'define', 'def', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Python'),
(956, 'Fill in the Blanks', 'In Python, a tuple is defined using ______.', '[]', '{}', '()', '<>', '()', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Python'),
(957, 'Fill in the Blanks', 'In Python, the keyword ______ is used for exception handling.', 'catch', 'try', 'except', 'error', 'except', 1, '2025-02-26 13:34:51', 'PUBLISHED', 'Python'),
(958, 'Fill in the Blanks', 'Question 1 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 1', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(959, 'MCQ', 'Question 1 for Digital Marketing - MCQ', 'Option A 1', 'Option B 1', 'Option C 1', 'Option D 1', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(960, 'True/False', 'Question 1 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(961, 'Fill in the Blanks', 'Question 2 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 2', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(962, 'MCQ', 'Question 2 for Digital Marketing - MCQ', 'Option A 2', 'Option B 2', 'Option C 2', 'Option D 2', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(963, 'True/False', 'Question 2 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(964, 'Fill in the Blanks', 'Question 3 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 3', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(965, 'MCQ', 'Question 3 for Digital Marketing - MCQ', 'Option A 3', 'Option B 3', 'Option C 3', 'Option D 3', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(966, 'True/False', 'Question 3 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(967, 'Fill in the Blanks', 'Question 4 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 4', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(968, 'MCQ', 'Question 4 for Digital Marketing - MCQ', 'Option A 4', 'Option B 4', 'Option C 4', 'Option D 4', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(969, 'True/False', 'Question 4 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(970, 'Fill in the Blanks', 'Question 5 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 5', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(971, 'MCQ', 'Question 5 for Digital Marketing - MCQ', 'Option A 5', 'Option B 5', 'Option C 5', 'Option D 5', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(972, 'True/False', 'Question 5 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(973, 'Fill in the Blanks', 'Question 6 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 6', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(974, 'MCQ', 'Question 6 for Digital Marketing - MCQ', 'Option A 6', 'Option B 6', 'Option C 6', 'Option D 6', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(975, 'True/False', 'Question 6 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(976, 'Fill in the Blanks', 'Question 7 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 7', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(977, 'MCQ', 'Question 7 for Digital Marketing - MCQ', 'Option A 7', 'Option B 7', 'Option C 7', 'Option D 7', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(978, 'True/False', 'Question 7 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(979, 'Fill in the Blanks', 'Question 8 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 8', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(980, 'MCQ', 'Question 8 for Digital Marketing - MCQ', 'Option A 8', 'Option B 8', 'Option C 8', 'Option D 8', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(981, 'True/False', 'Question 8 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(982, 'Fill in the Blanks', 'Question 9 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 9', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(983, 'MCQ', 'Question 9 for Digital Marketing - MCQ', 'Option A 9', 'Option B 9', 'Option C 9', 'Option D 9', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(984, 'True/False', 'Question 9 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(985, 'Fill in the Blanks', 'Question 10 for Digital Marketing - Fill in the Blanks', '', '', '', '', 'Answer 10', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(986, 'MCQ', 'Question 10 for Digital Marketing - MCQ', 'Option A 10', 'Option B 10', 'Option C 10', 'Option D 10', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(987, 'True/False', 'Question 10 for Digital Marketing - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Digital Marketing'),
(988, 'Fill in the Blanks', 'Question 1 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 1', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(989, 'MCQ', 'Question 1 for Cyber Security - MCQ', 'Option A 1', 'Option B 1', 'Option C 1', 'Option D 1', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(990, 'True/False', 'Question 1 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(991, 'Fill in the Blanks', 'Question 2 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 2', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(992, 'MCQ', 'Question 2 for Cyber Security - MCQ', 'Option A 2', 'Option B 2', 'Option C 2', 'Option D 2', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(993, 'True/False', 'Question 2 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(994, 'Fill in the Blanks', 'Question 3 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 3', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(995, 'MCQ', 'Question 3 for Cyber Security - MCQ', 'Option A 3', 'Option B 3', 'Option C 3', 'Option D 3', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(996, 'True/False', 'Question 3 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(997, 'Fill in the Blanks', 'Question 4 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 4', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(998, 'MCQ', 'Question 4 for Cyber Security - MCQ', 'Option A 4', 'Option B 4', 'Option C 4', 'Option D 4', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(999, 'True/False', 'Question 4 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1000, 'Fill in the Blanks', 'Question 5 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 5', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1001, 'MCQ', 'Question 5 for Cyber Security - MCQ', 'Option A 5', 'Option B 5', 'Option C 5', 'Option D 5', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1002, 'True/False', 'Question 5 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1003, 'Fill in the Blanks', 'Question 6 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 6', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1004, 'MCQ', 'Question 6 for Cyber Security - MCQ', 'Option A 6', 'Option B 6', 'Option C 6', 'Option D 6', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1005, 'True/False', 'Question 6 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1006, 'Fill in the Blanks', 'Question 7 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 7', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1007, 'MCQ', 'Question 7 for Cyber Security - MCQ', 'Option A 7', 'Option B 7', 'Option C 7', 'Option D 7', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1008, 'True/False', 'Question 7 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1009, 'Fill in the Blanks', 'Question 8 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 8', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1010, 'MCQ', 'Question 8 for Cyber Security - MCQ', 'Option A 8', 'Option B 8', 'Option C 8', 'Option D 8', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1011, 'True/False', 'Question 8 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1012, 'Fill in the Blanks', 'Question 9 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 9', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1013, 'MCQ', 'Question 9 for Cyber Security - MCQ', 'Option A 9', 'Option B 9', 'Option C 9', 'Option D 9', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1014, 'True/False', 'Question 9 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1015, 'Fill in the Blanks', 'Question 10 for Cyber Security - Fill in the Blanks', '', '', '', '', 'Answer 10', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1016, 'MCQ', 'Question 10 for Cyber Security - MCQ', 'Option A 10', 'Option B 10', 'Option C 10', 'Option D 10', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1017, 'True/False', 'Question 10 for Cyber Security - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'Cyber Security'),
(1018, 'Fill in the Blanks', 'Question 1 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 1', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1019, 'MCQ', 'Question 1 for PHP - MCQ', 'Option A 1', 'Option B 1', 'Option C 1', 'Option D 1', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1020, 'True/False', 'Question 1 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1021, 'Fill in the Blanks', 'Question 2 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 2', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1022, 'MCQ', 'Question 2 for PHP - MCQ', 'Option A 2', 'Option B 2', 'Option C 2', 'Option D 2', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1023, 'True/False', 'Question 2 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1024, 'Fill in the Blanks', 'Question 3 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 3', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1025, 'MCQ', 'Question 3 for PHP - MCQ', 'Option A 3', 'Option B 3', 'Option C 3', 'Option D 3', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1026, 'True/False', 'Question 3 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1027, 'Fill in the Blanks', 'Question 4 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 4', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1028, 'MCQ', 'Question 4 for PHP - MCQ', 'Option A 4', 'Option B 4', 'Option C 4', 'Option D 4', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1029, 'True/False', 'Question 4 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1030, 'Fill in the Blanks', 'Question 5 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 5', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1031, 'MCQ', 'Question 5 for PHP - MCQ', 'Option A 5', 'Option B 5', 'Option C 5', 'Option D 5', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1032, 'True/False', 'Question 5 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1033, 'Fill in the Blanks', 'Question 6 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 6', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1034, 'MCQ', 'Question 6 for PHP - MCQ', 'Option A 6', 'Option B 6', 'Option C 6', 'Option D 6', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1035, 'True/False', 'Question 6 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1036, 'Fill in the Blanks', 'Question 7 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 7', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1037, 'MCQ', 'Question 7 for PHP - MCQ', 'Option A 7', 'Option B 7', 'Option C 7', 'Option D 7', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1038, 'True/False', 'Question 7 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1039, 'Fill in the Blanks', 'Question 8 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 8', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1040, 'MCQ', 'Question 8 for PHP - MCQ', 'Option A 8', 'Option B 8', 'Option C 8', 'Option D 8', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1041, 'True/False', 'Question 8 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1042, 'Fill in the Blanks', 'Question 9 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 9', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1043, 'MCQ', 'Question 9 for PHP - MCQ', 'Option A 9', 'Option B 9', 'Option C 9', 'Option D 9', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1044, 'True/False', 'Question 9 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1045, 'Fill in the Blanks', 'Question 10 for PHP - Fill in the Blanks', '', '', '', '', 'Answer 10', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1046, 'MCQ', 'Question 10 for PHP - MCQ', 'Option A 10', 'Option B 10', 'Option C 10', 'Option D 10', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1047, 'True/False', 'Question 10 for PHP - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'PHP'),
(1048, 'Fill in the Blanks', 'Question 1 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 1', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1049, 'MCQ', 'Question 1 for ASP.NET - MCQ', 'Option A 1', 'Option B 1', 'Option C 1', 'Option D 1', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1050, 'True/False', 'Question 1 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1051, 'Fill in the Blanks', 'Question 2 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 2', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1052, 'MCQ', 'Question 2 for ASP.NET - MCQ', 'Option A 2', 'Option B 2', 'Option C 2', 'Option D 2', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1053, 'True/False', 'Question 2 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1054, 'Fill in the Blanks', 'Question 3 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 3', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1055, 'MCQ', 'Question 3 for ASP.NET - MCQ', 'Option A 3', 'Option B 3', 'Option C 3', 'Option D 3', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1056, 'True/False', 'Question 3 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1057, 'Fill in the Blanks', 'Question 4 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 4', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1058, 'MCQ', 'Question 4 for ASP.NET - MCQ', 'Option A 4', 'Option B 4', 'Option C 4', 'Option D 4', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1059, 'True/False', 'Question 4 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1060, 'Fill in the Blanks', 'Question 5 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 5', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1061, 'MCQ', 'Question 5 for ASP.NET - MCQ', 'Option A 5', 'Option B 5', 'Option C 5', 'Option D 5', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1062, 'True/False', 'Question 5 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1063, 'Fill in the Blanks', 'Question 6 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 6', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1064, 'MCQ', 'Question 6 for ASP.NET - MCQ', 'Option A 6', 'Option B 6', 'Option C 6', 'Option D 6', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1065, 'True/False', 'Question 6 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1066, 'Fill in the Blanks', 'Question 7 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 7', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1067, 'MCQ', 'Question 7 for ASP.NET - MCQ', 'Option A 7', 'Option B 7', 'Option C 7', 'Option D 7', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1068, 'True/False', 'Question 7 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1069, 'Fill in the Blanks', 'Question 8 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 8', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1070, 'MCQ', 'Question 8 for ASP.NET - MCQ', 'Option A 8', 'Option B 8', 'Option C 8', 'Option D 8', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1071, 'True/False', 'Question 8 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1072, 'Fill in the Blanks', 'Question 9 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 9', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1073, 'MCQ', 'Question 9 for ASP.NET - MCQ', 'Option A 9', 'Option B 9', 'Option C 9', 'Option D 9', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1074, 'True/False', 'Question 9 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1075, 'Fill in the Blanks', 'Question 10 for ASP.NET - Fill in the Blanks', '', '', '', '', 'Answer 10', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1076, 'MCQ', 'Question 10 for ASP.NET - MCQ', 'Option A 10', 'Option B 10', 'Option C 10', 'Option D 10', 'A', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1077, 'True/False', 'Question 10 for ASP.NET - True/False', 'True', 'False', '', '', 'True', 1, '2025-02-26 13:34:55', 'PUBLISHED', 'ASP.NET'),
(1078, 'Fill in the Blanks', 'In digital marketing, SEO stands for ______.', 'Search Engine Optimization', 'Simple Electronic Organization', 'Standardized Electronic Operation', 'Search Engine Operations', 'A', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Digital Marketing'),
(1079, 'Fill in the Blanks', 'Cyber Security is the practice of protecting ______ systems from digital attacks.', 'computers', 'networking', 'communication', 'all of the above', 'D', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Digital Marketing'),
(1080, 'Fill in the Blanks', 'PHP stands for ______ Hypertext Preprocessor.', 'Personal', 'Professional', 'Programming', 'PHP', 'C', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'PHP'),
(1081, 'Fill in the Blanks', 'ASP.NET is a framework developed by ______.', 'Google', 'Microsoft', 'Apple', 'Oracle', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'ASP.NET'),
(1082, 'Fill in the Blanks', 'The objective of SEO is to improve a website\'s ______ in search engine rankings.', 'position', 'appearance', 'visibility', 'load speed', 'C', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Digital Marketing'),
(1083, 'Fill in the Blanks', '________ is one of the biggest threats to Cyber Security, involving unauthorized access to information.', 'Phishing', 'Spamming', 'Hacking', 'Spoofing', 'C', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Cyber Security'),
(1084, 'Fill in the Blanks', 'In PHP, variables are prefixed with the symbol ______.', '$', '#', '&', '@', 'A', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'PHP'),
(1085, 'Fill in the Blanks', 'In ASP.NET, the ______ tag is used to define a button element.', '<button>', '<input>', '<submit>', '<div>', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'ASP.NET'),
(1086, 'Fill in the Blanks', 'The primary focus of Cyber Security is to safeguard sensitive ______ from theft.', 'hardware', 'personal data', 'software', 'databases', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Cyber Security'),
(1087, 'Fill in the Blanks', 'Digital Marketing includes SEO, content marketing, and ______ marketing.', 'video', 'email', 'social media', 'affiliate', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Digital Marketing'),
(1088, 'Fill in the Blanks', 'PHP scripts can run on ______ servers.', 'Apache', 'Nginx', 'IIS', 'All of the above', 'D', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'PHP'),
(1089, 'Fill in the Blanks', '______ is the study of digital marketing techniques, such as analytics, optimization, and more.', 'SEO', 'SMO', 'Content Marketing', 'Digital Analytics', 'D', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Digital Marketing'),
(1090, 'Fill in the Blanks', 'The most common method used to prevent hacking in Cyber Security is to use ______.', 'encryption', 'firewalls', 'password protection', 'biometric authentication', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Cyber Security'),
(1091, 'Fill in the Blanks', 'ASP.NET uses the ______ technology to enable easy deployment and maintenance.', 'MVC', 'ASP', 'WebForms', 'C#', 'A', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'ASP.NET'),
(1092, 'Fill in the Blanks', 'In digital marketing, the acronym CPC stands for ______ Cost per Click.', 'Cost per Conversion', 'Cost per Click', 'Click per Conversion', 'Click per Cost', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'Digital Marketing'),
(1093, 'Fill in the Blanks', 'PHP was originally created by ______ to manage personal webpages.', 'Larry Wall', 'Rasmus Lerdorf', 'Bill Gates', 'Dennis Ritchie', 'B', 1, '2025-02-26 13:35:00', 'PUBLISHED', 'PHP'),
(1094, 'Fill in the Blanks', 'In digital marketing, SEO stands for ______.', 'Search Engine Optimization', 'Simple Electronic Organization', 'Standardized Electronic Operation', 'Search Engine Operations', 'A', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Digital Marketing'),
(1095, 'Fill in the Blanks', 'Cyber Security is the practice of protecting ______ systems from digital attacks.', 'computers', 'networking', 'communication', 'all of the above', 'D', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Digital Marketing'),
(1096, 'Fill in the Blanks', 'PHP stands for ______ Hypertext Preprocessor.', 'Personal', 'Professional', 'Programming', 'PHP', 'C', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'PHP'),
(1097, 'Fill in the Blanks', 'ASP.NET is a framework developed by ______.', 'Google', 'Microsoft', 'Apple', 'Oracle', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'ASP.NET'),
(1098, 'Fill in the Blanks', 'The objective of SEO is to improve a website\'s ______ in search engine rankings.', 'position', 'appearance', 'visibility', 'load speed', 'C', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Digital Marketing'),
(1099, 'Fill in the Blanks', '________ is one of the biggest threats to Cyber Security, involving unauthorized access to information.', 'Phishing', 'Spamming', 'Hacking', 'Spoofing', 'C', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Cyber Security'),
(1100, 'Fill in the Blanks', 'In PHP, variables are prefixed with the symbol ______.', '$', '#', '&', '@', 'A', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'PHP'),
(1101, 'Fill in the Blanks', 'In ASP.NET, the ______ tag is used to define a button element.', '<button>', '<input>', '<submit>', '<div>', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'ASP.NET'),
(1102, 'Fill in the Blanks', 'The primary focus of Cyber Security is to safeguard sensitive ______ from theft.', 'hardware', 'personal data', 'software', 'databases', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Cyber Security'),
(1103, 'Fill in the Blanks', 'Digital Marketing includes SEO, content marketing, and ______ marketing.', 'video', 'email', 'social media', 'affiliate', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Digital Marketing'),
(1104, 'Fill in the Blanks', 'PHP scripts can run on ______ servers.', 'Apache', 'Nginx', 'IIS', 'All of the above', 'D', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'PHP'),
(1105, 'Fill in the Blanks', '______ is the study of digital marketing techniques, such as analytics, optimization, and more.', 'SEO', 'SMO', 'Content Marketing', 'Digital Analytics', 'D', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Digital Marketing'),
(1106, 'Fill in the Blanks', 'The most common method used to prevent hacking in Cyber Security is to use ______.', 'encryption', 'firewalls', 'password protection', 'biometric authentication', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Cyber Security'),
(1107, 'Fill in the Blanks', 'ASP.NET uses the ______ technology to enable easy deployment and maintenance.', 'MVC', 'ASP', 'WebForms', 'C#', 'A', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'ASP.NET'),
(1108, 'Fill in the Blanks', 'In digital marketing, the acronym CPC stands for ______ Cost per Click.', 'Cost per Conversion', 'Cost per Click', 'Click per Conversion', 'Click per Cost', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'Digital Marketing'),
(1109, 'Fill in the Blanks', 'PHP was originally created by ______ to manage personal webpages.', 'Larry Wall', 'Rasmus Lerdorf', 'Bill Gates', 'Dennis Ritchie', 'B', 1, '2025-02-26 13:35:05', 'PUBLISHED', 'PHP'),
(1110, 'Fill in the Blanks', 'In C, a function is defined using the ______ keyword.', 'int', 'float', 'string', 'char', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1111, 'Fill in the Blanks', 'In C++, a class is a ______.', 'object', 'function', 'method', 'constructor', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1112, 'Fill in the Blanks', 'In Java, the main method must have the ______ signature.', 'public static void main', 'void main', 'public static void main(String[] args)', 'public void main', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1113, 'Fill in the Blanks', 'In Python, a list is a ______ data structure.', 'array', 'list', 'tuple', 'string', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1114, 'Fill in the Blanks', 'In PHP, variables start with a ______ symbol.', '$', '&', '@', '$', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1115, 'Fill in the Blanks', 'In ASP.NET, the web pages are written in ______ language.', 'C#', 'HTML', 'PHP', 'JavaScript', 'C', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1116, 'Fill in the Blanks', 'In Digital Marketing, SEO stands for ______.', 'Search Engine Optimization', 'Search Engine Optimization', 'Search Engine Optimization', 'Cost Per Click', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1117, 'Fill in the Blanks', 'In Cyber Security, phishing is a form of ______ attack.', 'social engineering', 'hacking', 'data mining', 'spoofing', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1118, 'Fill in the Blanks', 'In C, a pointer holds the ______ of a variable.', 'address', 'pointer', 'integer', 'pointer', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1119, 'Fill in the Blanks', 'In C++, a constructor is a special function used for ______.', 'initialize objects', 'call functions', 'manage resources', 'create object', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1120, 'Fill in the Blanks', 'In Java, the default value of an integer is ______.', '0', '1', 'null', 'false', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1121, 'Fill in the Blanks', 'In Python, strings are enclosed in ______.', 'single quotes', 'double quotes', 'triple quotes', 'single or double quotes', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1122, 'Fill in the Blanks', 'In PHP, arrays are created using the ______ keyword.', 'array', 'object', 'set', 'array_list', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1123, 'Fill in the Blanks', 'In ASP.NET, the default extension for web pages is ______.', '.aspx', '.html', '.htm', '.php', 'C', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1124, 'Fill in the Blanks', 'In Digital Marketing, CPC stands for ______.', 'Cost Per Click', 'Cost Per Click', 'Click Profit', 'Cost Per Click', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C'),
(1125, 'Fill in the Blanks', 'In Cyber Security, a firewall is used to protect the system from ______ attacks.', 'cyber', 'public', 'private', 'route', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1126, 'Fill in the Blanks', 'In C, the address of a variable is stored in a ______.', 'pointer', 'null', 'file', 'write', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1127, 'Fill in the Blanks', 'In C++, the keyword used to create a constant is ______.', 'const', 'volatile', 'inline', 'readonly', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1128, 'Fill in the Blanks', 'In Java, the keyword to create a new object is ______.', 'new', 'add', 'clear', 'delete', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1129, 'Fill in the Blanks', 'In Python, to remove an item from a list, use the ______ method.', 'remove', 'split', 'remove_at', 'shift', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++');
INSERT INTO `questions` (`id`, `question_type`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`, `created_at`, `status`, `subject`) VALUES
(1130, 'Fill in the Blanks', 'In PHP, the function to include a file is ______.', 'include', 'add', 'download', 'list', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1131, 'Fill in the Blanks', 'In ASP.NET, the file that contains settings for a web application is ______.', 'web.config', 'app.config', 'website', 'console', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1132, 'Fill in the Blanks', 'In Digital Marketing, CTR stands for ______.', 'Click Through Rate', 'Click Through Rate', 'Ad Spend', 'Conversion Rate', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1133, 'Fill in the Blanks', 'In Cyber Security, encryption is used to protect ______ data.', 'sensitive', 'encoded', 'hashing', 'obfuscation', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1134, 'Fill in the Blanks', 'In C, a for loop is used to iterate over a ______.', 'array', 'map', 'loop', 'matrix', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1135, 'Fill in the Blanks', 'In C++, the default constructor is called when an object is ______.', 'constructed', 'initialized', 'destructed', 'instantiated', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1136, 'Fill in the Blanks', 'In Java, a class is a blueprint for creating ______.', 'objects', 'array', 'method', 'boolean', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1137, 'Fill in the Blanks', 'In Python, the ______ function returns the length of a list.', 'len()', 'print()', 'input()', 'size()', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1138, 'Fill in the Blanks', 'In PHP, the function to check if a variable is empty is ______.', 'empty()', 'isset()', 'empty_var()', 'check()', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1139, 'Fill in the Blanks', 'In ASP.NET, the ______ attribute is used to define a route for a web page.', '[Route]', 'App_Route', 'RouteMap', 'RoutePath', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'C++'),
(1140, 'Fill in the Blanks', 'In C, a function is defined using the ______ keyword.', 'float', 'string', 'string', 'char', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1141, 'Fill in the Blanks', 'In C++, a class is a ______.', 'function', 'method', 'method', 'constructor', 'C', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1142, 'Fill in the Blanks', 'In Java, the main method must have the ______ signature.', 'void main', 'public static void main(String[] args)', 'public static void main(String[] args)', 'public void main', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1143, 'Fill in the Blanks', 'In Python, a list is a ______ data structure.', 'list', 'tuple', 'tuple', 'string', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1144, 'Fill in the Blanks', 'In PHP, variables start with a ______ symbol.', '&', '@', '@', '$', 'C', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1145, 'Fill in the Blanks', 'In ASP.NET, the web pages are written in ______ language.', 'HTML', 'PHP', 'PHP', 'JavaScript', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1146, 'Fill in the Blanks', 'In Digital Marketing, SEO stands for ______.', 'Search Engine Optimization', 'Search Engine Optimization', 'Search Engine Optimization', 'Cost Per Click', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1147, 'Fill in the Blanks', 'In Cyber Security, phishing is a form of ______ attack.', 'hacking', 'data mining', 'data mining', 'spoofing', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1148, 'Fill in the Blanks', 'In C, a pointer holds the ______ of a variable.', 'pointer', 'pointer', 'integer', 'pointer', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1149, 'Fill in the Blanks', 'In C++, a constructor is a special function used for ______.', 'call functions', 'manage resources', 'manage resources', 'create object', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1150, 'Fill in the Blanks', 'In Java, the default value of an integer is ______.', '1', 'null', 'null', 'false', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1151, 'Fill in the Blanks', 'In Python, strings are enclosed in ______.', 'double quotes', 'triple quotes', 'triple quotes', 'single or double quotes', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1152, 'Fill in the Blanks', 'In PHP, arrays are created using the ______ keyword.', 'object', 'set', 'set', 'array_list', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1153, 'Fill in the Blanks', 'In ASP.NET, the default extension for web pages is ______.', '.html', '.htm', '.htm', '.php', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1154, 'Fill in the Blanks', 'In Digital Marketing, CPC stands for ______.', 'Cost Per Click', 'Click Profit', 'Click Profit', 'Cost Per Click', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Java'),
(1155, 'Fill in the Blanks', 'In Cyber Security, a firewall is used to protect the system from ______ attacks.', 'public', 'private', 'private', 'route', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1156, 'Fill in the Blanks', 'In C, the address of a variable is stored in a ______.', 'null', 'file', 'file', 'write', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1157, 'Fill in the Blanks', 'In C++, the keyword used to create a constant is ______.', 'triple quotes', 'inline', 'inline', 'readonly', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1158, 'Fill in the Blanks', 'In Java, the keyword to create a new object is ______.', 'set', 'clear', 'clear', '', 'C', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1159, 'Fill in the Blanks', 'In Python, to remove an item from a list, use the ______ method.', '.htm', 'remove_at', 'remove_at', '', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1160, 'Fill in the Blanks', 'In PHP, the function to include a file is ______.', 'Click Profit', 'add', 'download', '', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1161, 'Fill in the Blanks', 'In ASP.NET, the file that contains settings for a web application is ______.', 'private', 'website', 'website', '', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1162, 'Fill in the Blanks', 'In Digital Marketing, CTR stands for ______.', 'file', 'Ad Spend', 'Ad Spend', '', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1163, 'Fill in the Blanks', 'In Cyber Security, encryption is used to protect ______ data.', 'inline', 'hashing', 'hashing', '', 'C', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1164, 'Fill in the Blanks', 'In C, a for loop is used to iterate over a ______.', 'clear', '', '', '', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1165, 'Fill in the Blanks', 'In C++, the default constructor is called when an object is ______.', 'remove_at', '', '', '', 'B', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1166, 'Fill in the Blanks', 'In Java, a class is a blueprint for creating ______.', 'add', '', '', '', 'A', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1167, 'Fill in the Blanks', 'In Python, the ______ function returns the length of a list.', 'website', '', '', '', '', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1168, 'Fill in the Blanks', 'In PHP, the function to check if a variable is empty is ______.', 'Ad Spend', '', '', '', '', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1169, 'Fill in the Blanks', 'In ASP.NET, the ______ attribute is used to define a route for a web page.', 'hashing', '', '', '', '', 1, '2025-02-26 13:35:10', 'PUBLISHED', 'Python'),
(1170, 'MCQ', 'What is the primary purpose of a firewall?', 'Prevent unauthorized access', 'Block spam emails', 'Enhance system speed', 'Monitor network traffic', 'A', 1, '2025-03-02 20:35:15', 'PUBLISHED', 'Cyber Security'),
(1171, 'MCQ', 'What does VPN stand for?', 'Virtual Private Network', 'Variable Private Network', 'Virtual Public Network', 'Very Private Network', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1172, 'MCQ', 'Which is not an example of a malware?', 'Antivirus', 'Virus', 'Trojan', 'Spyware', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1173, 'MCQ', 'Which encryption algorithm is widely used?', 'AES', 'RSA', 'SHA', 'MD5', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1174, 'MCQ', 'What does a DDoS attack stand for?', 'Distributed Denial of Service', 'Distributed Data of Service', 'Denial of Service', 'Dynamic Denial of Service', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1175, 'MCQ', 'Which of the following is an important part of cybersecurity?', 'Authentication', 'Authorization', 'Encryption', 'All of the above', 'D', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1176, 'MCQ', 'What does the term \'Phishing\' refer to?', 'A type of malware', 'Fake email attempting to steal personal information', 'A software vulnerability', 'None of the above', 'B', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1177, 'MCQ', 'What is a zero-day attack?', 'An attack exploiting a vulnerability that has no patch', 'An attack after a patch has been released', 'An attack targeting a zero-day software', 'A type of firewall attack', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1178, 'MCQ', 'Which of the following is a two-factor authentication method?', 'Password and pin', 'Password and SMS code', 'Password and captcha', 'None of the above', 'B', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1179, 'MCQ', 'What is the best way to secure a password?', 'Use a long, complex password', 'Use your birthdate', 'Use the same password for all accounts', 'Use easily memorable passwords', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1180, 'MCQ', 'What is the primary goal of penetration testing?', 'To break into a system', 'To find vulnerabilities and fix them', 'To hack into a network', 'To bypass firewalls', 'B', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1181, 'MCQ', 'What is encryption?', 'The process of making data unreadable to unauthorized users', 'The process of breaking into a system', 'The process of deleting sensitive information', 'None of the above', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1182, 'MCQ', 'Which of the following is a type of social engineering attack?', 'Phishing', 'SQL Injection', 'Denial of Service', 'Buffer Overflow', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1183, 'MCQ', 'What is the main purpose of an IDS (Intrusion Detection System)?', 'Detect unauthorized access', 'Prevent unauthorized access', 'Monitor system health', 'Block DDoS attacks', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1184, 'MCQ', 'Which protocol is used for secure web browsing?', 'HTTPS', 'HTTP', 'FTP', 'SMTP', 'A', 1, '2025-03-02 20:35:16', 'PUBLISHED', 'Cyber Security'),
(1185, 'MCQ', 'What is the output of print(2 ** 3)?', '5', '6', '8', '9', '8', 1, '2025-03-03 11:24:36', '', 'Python'),
(1186, 'MCQ', 'Which of the following is used to define a block of code in Python?', '{}', '()', '[]', 'Indentation', 'Indentation', 1, '2025-03-03 11:24:36', '', 'Python'),
(1187, 'MCQ', 'What is the correct way to declare a variable in Python?', 'var x = 5;', 'x = 5', 'int x = 5;', 'let x = 5;', 'x = 5', 1, '2025-03-03 11:24:36', '', 'Python'),
(1188, 'MCQ', 'Which function is used to get input from the user in Python?', 'input()', 'scanf()', 'cin()', 'get()', 'input()', 1, '2025-03-03 11:24:36', '', 'Python'),
(1189, 'MCQ', 'Which keyword is used to define a function in Python?', 'define', 'func', 'def', 'function', 'def', 1, '2025-03-03 11:24:36', '', 'Python'),
(1190, 'MCQ', 'Which of the following is a correct list declaration?', '{1, 2, 3}', '[1, 2, 3]', '(1, 2, 3)', '<1, 2, 3>', '[1, 2, 3]', 1, '2025-03-03 11:24:36', '', 'Python'),
(1191, 'MCQ', 'What does the `len()` function do?', 'Returns length of an object', 'Sorts a list', 'Converts to string', 'Finds max value', 'Returns length of an object', 1, '2025-03-03 11:24:36', '', 'Python'),
(1192, 'MCQ', 'Which symbol is used for comments in Python?', '//', '#', '/* */', '--', '#', 1, '2025-03-03 11:24:36', '', 'Python'),
(1193, 'MCQ', 'What will `print(\"Hello\" * 3)` output?', 'HelloHelloHello', 'Hello 3', 'HelloHello', 'Error', 'HelloHelloHello', 1, '2025-03-03 11:24:36', '', 'Python'),
(1194, 'MCQ', 'What is the correct file extension for Python files?', '.java', '.py', '.pyt', '.txt', '.py', 1, '2025-03-03 11:24:36', '', 'Python'),
(1195, 'MCQ', 'What is the result of 5 // 2?', '2', '2.5', '3', '2.0', '2', 1, '2025-03-03 11:24:36', '', 'Python'),
(1196, 'MCQ', 'Which data type is immutable in Python?', 'List', 'Dictionary', 'Set', 'Tuple', 'Tuple', 1, '2025-03-03 11:24:36', '', 'Python'),
(1197, 'MCQ', 'How do you start a for loop in Python?', 'for x to y', 'foreach x in y', 'for x in range(y)', 'loop x from y', 'for x in range(y)', 1, '2025-03-03 11:24:36', '', 'Python'),
(1198, 'MCQ', 'Which function is used to convert a string to an integer?', 'int()', 'str()', 'float()', 'bool()', 'int()', 1, '2025-03-03 11:24:36', '', 'Python'),
(1199, 'MCQ', 'How do you create an empty dictionary?', '[]', '{}', '()', 'dict()', 'dict()', 1, '2025-03-03 11:24:36', '', 'Python'),
(1200, 'MCQ', 'Which function is used to remove an item from a list?', 'delete()', 'remove()', 'discard()', 'drop()', 'remove()', 1, '2025-03-03 11:24:36', '', 'Python'),
(1201, 'MCQ', 'What is the output of `bool([])`?', 'True', 'False', 'Error', 'None', 'False', 1, '2025-03-03 11:24:36', '', 'Python'),
(1202, 'MCQ', 'How do you check the type of a variable?', 'type()', 'typeof()', 'isinstance()', 'checktype()', 'type()', 1, '2025-03-03 11:24:36', '', 'Python'),
(1203, 'MCQ', 'Which module is used for working with regular expressions in Python?', 're', 'regex', 'pattern', 'match', 're', 1, '2025-03-03 11:24:36', '', 'Python'),
(1204, 'MCQ', 'What is the result of `3 * \"abc\"`?', 'abcabcabc', 'Error', 'abc', 'abcabc', 'abcabcabc', 1, '2025-03-03 11:24:36', '', 'Python'),
(1205, 'MCQ', 'What is the size of an int in C?', '2 bytes', '4 bytes', '8 bytes', 'Depends on system', 'D', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1206, 'MCQ', 'What is the default value of a static variable in C?', '0', 'NULL', 'undefined', 'garbage value', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1207, 'MCQ', 'Which function is used to dynamically allocate memory in C?', 'malloc', 'calloc', 'realloc', 'free', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1208, 'MCQ', 'Which header file is required to use the printf() function in C?', 'stdio.h', 'stdlib.h', 'math.h', 'string.h', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1209, 'MCQ', 'Which operator is used to access members of a structure in C?', '.', '->', '!', '*', 'B', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1210, 'MCQ', 'What is the range of short data type in C?', '-32,768 to 32,767', '-32768 to 32767', '-2147483648 to 2147483647', 'None of the above', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1211, 'MCQ', 'What is the correct syntax to declare an array in C?', 'int arr[];', 'int[] arr;', 'arr int[];', 'array int[];', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1212, 'MCQ', 'What is the purpose of the break statement in C?', 'Exit from loop', 'Skip the current iteration', 'Go back to the start of loop', 'None of the above', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1213, 'MCQ', 'What is the size of an integer in C for a 64-bit system?', '2 bytes', '4 bytes', '8 bytes', '16 bytes', 'B', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1214, 'MCQ', 'Which function is used to get input from the user in C?', 'scanf()', 'getchar()', 'input()', 'read()', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1215, 'MCQ', 'What is the purpose of the return statement in a function in C?', 'To exit from the function', 'To print output', 'To declare a variable', 'None of the above', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1216, 'MCQ', 'Which of the following is a valid variable name in C?', '_variable', '123variable', 'variable name', 'void', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1217, 'MCQ', 'Which operator is used to compare two values in C?', '0', '0', '>', '<', 'B', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1218, 'MCQ', 'Which of the following is not a looping structure in C?', 'for', 'while', 'repeat', 'do-while', 'C', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1219, 'MCQ', 'What is the correct syntax to include a user-defined header file in C?', '#include \'file.h\'', '#include <file.h>', '#include file.h', '#include file', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C'),
(1220, 'MCQ', 'Which of the following is the correct syntax for a constructor in C++?', 'Classname() {}', 'Constructor() {}', 'Class::Constructor() {}', 'Classname{} {}', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C++'),
(1221, 'MCQ', 'Which of the following is used to initialize a class in C++?', 'Constructor', 'Destructor', 'Initialization List', 'Member Function', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C++'),
(1222, 'MCQ', 'Which operator is used for dynamic memory allocation in C++?', 'malloc', 'calloc', 'new', 'alloc', 'C', 1, '2025-03-05 06:41:25', 'PENDING', 'C++'),
(1223, 'MCQ', 'Which of the following is the default access modifier for members of a class in C++?', 'public', 'private', 'protected', 'none', 'B', 1, '2025-03-05 06:41:25', 'PENDING', 'C++'),
(1224, 'MCQ', 'Which feature of C++ provides the capability to extend a class?', 'Inheritance', 'Abstraction', 'Encapsulation', 'Polymorphism', 'A', 1, '2025-03-05 06:41:25', 'PENDING', 'C++'),
(1225, 'MCQ', 'Which of the following is not a valid operator in C++?', '+', '-', '0', '++', '0', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1226, 'MCQ', 'What is the correct way to declare a function pointer in C++?', 'int* ptr()', 'int* ptr', 'void (*ptr)(int)', 'void ptr()', 'C', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1227, 'MCQ', 'Which method is used to return an object from a function in C++?', 'return object', 'return type', 'return this', 'return class', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1228, 'MCQ', 'Which of the following is a type of polymorphism in C++?', 'Compile-time polymorphism', 'Run-time polymorphism', 'Both', 'None', 'C', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1229, 'MCQ', 'Which of the following is used to destroy an object in C++?', 'delete', 'destroy', 'free', 'freeobject', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1230, 'MCQ', 'What is the size of a C++ class object with no data members?', '0 bytes', '1 byte', '4 bytes', 'None of the above', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1231, 'MCQ', 'Which C++ feature is used to achieve data hiding?', 'Abstraction', 'Encapsulation', 'Inheritance', 'Polymorphism', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1232, 'MCQ', 'What is the purpose of the \'virtual\' keyword in C++?', 'To declare a destructor', 'To define a class', 'To allow method overriding', 'None', 'C', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1233, 'MCQ', 'Which type of inheritance is supported by C++?', 'Single inheritance', 'Multiple inheritance', 'Multilevel inheritance', 'All of the above', 'D', 1, '2025-03-05 06:41:26', 'PENDING', 'C++'),
(1234, 'MCQ', 'Which of the following is not a valid data type in Java?', 'int', 'float', 'double', 'string', 'D', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1235, 'MCQ', 'Which keyword is used to define a class in Java?', 'class', 'def', 'function', 'class_name', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1236, 'MCQ', 'Which of these is a method of the String class in Java?', 'length()', 'size()', 'count()', 'all of the above', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1237, 'MCQ', 'Which of the following is used for exception handling in Java?', 'try', 'catch', 'finally', 'All of the above', 'D', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1238, 'MCQ', 'Which of these is not a Java access modifier?', 'public', 'private', 'protected', 'default', 'D', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1239, 'MCQ', 'What is the default value of a boolean variable in Java?', 'true', 'false', 'null', '0', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1240, 'MCQ', 'Which method is used to start a thread in Java?', 'start()', 'run()', 'init()', 'new()', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1241, 'MCQ', 'Which class is used to read input from the user in Java?', 'Scanner', 'InputStream', 'BufferedReader', 'All of the above', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1242, 'MCQ', 'What is the base class for all exceptions in Java?', 'Exception', 'Throwable', 'Error', 'Object', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1243, 'MCQ', 'Which of the following is used to make a class abstract in Java?', 'abstract', 'class', 'interface', 'void', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1244, 'MCQ', 'Which method in Java is used to compare two strings?', 'equals()', 'compare()', '0', 'None', 'A', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1245, 'MCQ', 'Which of the following is used to define a constant in Java?', 'const', 'final', 'static', 'constant', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1246, 'MCQ', 'What is the default size of a char in Java?', '1 byte', '2 bytes', '4 bytes', '8 bytes', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1247, 'MCQ', 'Which of these is used to create a new thread in Java?', 'Thread.run()', 'new Thread()', 'Thread.create()', 'startThread()', 'B', 1, '2025-03-05 06:41:26', 'PENDING', 'Java'),
(1248, 'MCQ', 'Which of the following is used for multithreading in Java?', 'Thread', 'Runnable', 'Executor', 'All of the above', 'D', 1, '2025-03-05 06:41:26', 'PENDING', 'Java');

-- --------------------------------------------------------

--
-- Table structure for table `selected_papers`
--

CREATE TABLE `selected_papers` (
  `id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `total_marks` int(11) NOT NULL,
  `mcq_count` int(11) DEFAULT 0,
  `fill_count` int(11) DEFAULT 0,
  `truefalse_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `selected_papers`
--

INSERT INTO `selected_papers` (`id`, `subject`, `total_marks`, `mcq_count`, `fill_count`, `truefalse_count`, `created_at`) VALUES
(20, 'C++', 20, 10, 10, 0, '2025-03-05 06:01:08'),
(21, 'Java', 20, 10, 5, 5, '2025-03-05 06:41:55'),
(22, 'Java', 20, 10, 5, 5, '2025-03-05 06:42:28'),
(23, 'Java', 20, 10, 5, 5, '2025-03-05 06:42:35'),
(24, 'Java', 20, 10, 5, 5, '2025-03-05 06:42:49'),
(25, 'C++', 20, 10, 10, 0, '2025-03-05 06:56:28'),
(26, 'ASP.NET', 10, 10, 5, 0, '2025-03-05 06:57:01'),
(27, 'C++', 20, 10, 0, 10, '2025-03-05 06:58:11');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `admission_date` date DEFAULT NULL,
  `points` int(11) DEFAULT 0,
  `profile_image` varchar(255) DEFAULT 'default_profile.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `join_date` date DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `username`, `password`, `email`, `name`, `mobile`, `address`, `join_date`, `profile_image`) VALUES
(51, 'parag', '$2y$10$F8CiSU5HW67qtOxuQVf71.4fQxWmPbrWQL3IAtzVZkympFeNH3cc.', 'hadiyaparag12@gmail.com', '', '', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `true_false_questions`
--

CREATE TABLE `true_false_questions` (
  `id` int(11) NOT NULL,
  `question_text` varchar(255) NOT NULL,
  `correct_option` enum('True','False') NOT NULL,
  `marks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `true_false_questions`
--

INSERT INTO `true_false_questions` (`id`, `question_text`, `correct_option`, `marks`) VALUES
(534, 'C is a case-sensitive programming language.', 'True', 10),
(535, 'The `main()` function is not required in every C program.', 'False', 10),
(536, 'In C, comments can be written using `//` for single-line and `/* */` for multi-line.', 'True', 10),
(537, 'The `printf()` function is used to take input from the user.', 'False', 10),
(538, 'C supports both `while` and `for` loops.', 'True', 10),
(539, 'In C, arrays start with index 1.', 'False', 10),
(540, 'A variable declared inside a function is accessible globally.', 'False', 10),
(541, 'The `sizeof` operator is used to determine the size of a variable or data type.', 'True', 10),
(542, 'Functions in C must always return a value.', 'False', 10),
(543, 'The `break` statement is used to exit from a loop or switch statement.', 'True', 10);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('teacher','student') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fill_blank_questions`
--
ALTER TABLE `fill_blank_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `selected_papers`
--
ALTER TABLE `selected_papers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`),
  ADD UNIQUE KEY `subject_name` (`subject_name`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `true_false_questions`
--
ALTER TABLE `true_false_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `exam_results`
--
ALTER TABLE `exam_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1355;

--
-- AUTO_INCREMENT for table `fill_blank_questions`
--
ALTER TABLE `fill_blank_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `mcq_questions`
--
ALTER TABLE `mcq_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=373;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1249;

--
-- AUTO_INCREMENT for table `selected_papers`
--
ALTER TABLE `selected_papers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `true_false_questions`
--
ALTER TABLE `true_false_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=544;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
