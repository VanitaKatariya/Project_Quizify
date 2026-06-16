<?php
session_start(); // Start session
include '../config/db_connect.php'; // Database connection

$message = "";

// Redirect if email & password are not set in session
if (!isset($_SESSION['signup_email']) || !isset($_SESSION['signup_password'])) {
    header("Location: student_signup.php");
    exit();
}

$email = $_SESSION['signup_email'];
$password = $_SESSION['signup_password']; // Plain text password

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); // Prevent XSS

    // Validate username (only alphanumeric, 3-50 characters)
    if (!preg_match("/^[a-zA-Z0-9_]{3,50}$/", $username)) {
        $message = "<span style='color: red;'>❌ Invalid username. Only alphanumeric characters allowed!</span>";
    } else {
        // Check if username exists in the students table
        $check_sql = "SELECT username FROM students WHERE username = ?";
        $stmt = $conn->prepare($check_sql);

        if ($stmt === false) {
            die("❌ Database Error: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "<span style='color: red;'>❌ Username already taken. Please choose another one.</span>";
        } else {
            // Hash password before storing
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert into database
            $stmt = $conn->prepare("INSERT INTO students (username, password, email) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $email);

            if ($stmt->execute()) {
                $stmt->close();

                // Remove session variables after registration
                unset($_SESSION['signup_email']);
                unset($_SESSION['signup_password']);
                unset($_SESSION['signup_username']);

                $conn->close();

                // Redirect to student login page
                header("Location: student_login.php");
                exit();
            } else {
                $message = "<span style='color: red;'>❌ Registration failed. Please try again.</span>";
            }
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Username</title>
    <style>
          body {
            background-color: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .UsernameCreate {
            background-color: #000479;
            max-width: 350px;
            max-height: 535px;
        }

        .Form {
            max-width: 350px;
            max-height: 535px;
            padding: 40px;
        }

        .Heading {
            align-items: center;
            display: flex;
            /* margin-left: 32px; */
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
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            border: transparent;
            margin-bottom: 7px;
            margin-top: 7px;
        }


        .alpha {
            margin-top: 0;
        }

        .CreateAccount_Button {
            align-items: center;
            justify-content: center;
            display: flex;
        }

        .btn_createAccount {
            height: 40px;
            width: 270px;
            border-radius: 5px;
            padding: 10px;
            background-color:#E7A811;
            border: transparent;
            text-decoration: none;
            color: white;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="UsernameCreate">
        <form class="Form" action="" method="POST">
            <div class="Heading">
                <h2>Final step</h2>
            </div>
            <div class="MessageForCode">
                <p>Thank you for signing up!</p>
            </div>
            <div class="InputFeilds">
                <input type="text" name="username" class="InputBox" placeholder="Enter a username" required>
            </div>
            <div class="MessageForCode">
                <p class="alpha">It can be alphanumeric.</p>
            </div>

            <!-- Display messages -->
            <div class="<?php echo strpos($message, '❌') !== false ? 'error-message' : 'success-message'; ?>">
                <?php echo $message; ?>
            </div>

            <div class="CreateAccount_Button">
                <button type="submit" class="btn_createAccount">Sumit</button>
            </div>
        </form>
    </div>
</body>
</html>
