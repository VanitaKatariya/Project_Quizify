<?php
include '../config/db_connect.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hashing
    $email = $_POST['email'];
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $admission_date = $_POST['admission_date'];

    // Check if username exists
    $checkUser = "SELECT * FROM teachers WHERE username='$username'";
    $result = $conn->query($checkUser);

    if ($result->num_rows > 0) {
        echo "<script>alert('Username already exists! Try another.');</script>";
    } else {
        // Insert query
        $sql = "INSERT INTO students (username, password, email, name, mobile, address, admission_date) 
                VALUES ('$username', '$password', '$email', '$name', '$mobile', '$address', '$admission_date')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Teacher added successfully!');</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .main-container {
            display: flex;
        }
        /* .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #333;
            color: white;
            padding: 20px;
        } */
        .content {
            flex: 1;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: -230px;   
        }
        .container {
            width: 500px;
            padding: 20px;
            background: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        h2 {
            text-align: center;
        }
        label {
            font-weight: bold;
        }
        input, button {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        .btn_Add_Teacher {
            background-color: #E7A811;
            color: white;
            border: none;
            cursor: pointer;
        }
       
        #usernameStatus {
            color: red;
            font-size: 14px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <?php include 'SidePanel.php'; ?>
    </div>

    <div class="content">
        <div class="container">
            <h2>Add New Student</h2>
            <form method="POST" action="">
                <label>Username:</label>
                <input type="text" name="username" id="username" required>
                <span id="usernameStatus"></span>

                <label>Password:</label>
                <input type="password" name="password" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Name:</label>
                <input type="text" name="name" required>

                <label>Mobile:</label>
                <input type="text" name="mobile" required>

                <label>Address:</label>
                <input type="text" name="address" required>

                <label>Admission Date:</label>
                <input type="date" name="admission_date" required>

                <button type="submit" class="btn_Add_Teacher">Add New Student</button>
            </form>
        </div>
    </div>
</div>

<script>
// AJAX to check if username is already registered
$(document).ready(function(){
    $("#username").keyup(function(){
        var username = $(this).val();
        if (username.length > 2) {
            $.ajax({
                url: "check_username.php",
                method: "POST",
                data: { username: username },
                success: function(response) {
                    if (response == "taken") {
                        $("#usernameStatus").html("Username already registered!").css("color", "red");
                    } else {
                        $("#usernameStatus").html("Username available!").css("color", "green");
                    }
                }
            });
        } else {
            $("#usernameStatus").html("");
        }
    });
});
</script>

</body>
</html>
