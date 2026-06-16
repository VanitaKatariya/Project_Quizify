<?php
session_start();
include 'Navbar.php';
include '../config/db_connect.php';

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

// Get logged-in user's username
$user_username = $_SESSION['username'];

// Fetch notifications with question_text from the questions table
$sql = "SELECT er.id, er.student_username, er.student_name, q.question_text, er.student_answer, er.correct_answer, er.marks_obtained, er.exam_date 
        FROM exam_results er
        JOIN questions q ON er.question_id = q.id
        WHERE er.student_username = ?
        ORDER BY er.exam_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_username);
$stmt->execute();
$result = $stmt->get_result();
?>

<html>
<head>
    <title>Notification Page</title>
    <style>
        .container {
            margin-left: 250px;
            margin-right: 250px;
            margin-top: 70px;
        }
        .HeadingOfNotification {
            font-size: 30px;
            color: white;
            text-align: center;
        }
        .Notifications_Container {
            margin-top: 30px;
        }
        .single_Notification {
            background-color: #f1f1f1;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            border: 2px solid #000479;
            color: black;
            justify-content: space-between;
        }
        .note {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .Timing {
            font-size: 14px;
            color: #666;
        }
        .hr {
            margin-top: 25px;
            color: #424242;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="Notification">
            <div class="Heading">
                <p class="HeadingOfNotification">Notifications</p>
                <div class="Notifications_Container">
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                            <div class="single_Notification">
                                <p class="note">Your Question "<?php echo htmlspecialchars($row['question_text']); ?>" is Submitted with the answer "<?php echo htmlspecialchars($row['student_answer']); ?>".</p>
                                <p class="Timing"><?php echo time_elapsed_string($row['exam_date']); ?></p>
                            </div>
                            <hr class="hr">
                    <?php }
                    } else {
                        echo "<p>No notifications found.</p>";
                    } ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
// Function to format time elapsed
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $string = [
        'y' => 'year',
        'm' => 'month',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second'
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>
