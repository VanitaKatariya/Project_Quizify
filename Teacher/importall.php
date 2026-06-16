<?php
session_start();
require_once __DIR__ . '/SimpleXLSX.php'; // Include SimpleXLSX library
require '../config/db_connect.php'; // Database connection

use Shuchkin\SimpleXLSX;

if ($_FILES['file']['name']) {
    $file = $_FILES['file']['tmp_name'];

    // Load the XLSX file
    if ($xlsx = SimpleXLSX::parse($file)) {
        $data = $xlsx->rows();
        
        // Check if data exists
        if (count($data) <= 1) {
            die("Error: No valid data found in the file.");
        }

        // Prepare SQL statement
        $stmt = $pdo->prepare("
            INSERT INTO questions 
            (question_type, question_text, option_a, option_b, option_c, option_d, correct_option, marks, subject) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($data as $index => $row) {
            if ($index == 0) continue; // Skip header row
            
            // Validate row format
            if (count($row) < 9) {
                die("Error: Invalid format at row " . ($index + 1));
            }

            // Extract values
            list($type, $text, $a, $b, $c, $d, $correct, $marks, $subject) = $row;

            // Normalize question type
            $type = trim($type); // Remove any extra spaces
            if ($type === 'FillintheBlanks') {
                $type = 'Fill in the Blanks';
            }

            // Ensure `marks` is valid
            if (empty($marks) || !is_numeric($marks)) {
                die("Error: Invalid marks in row " . ($index + 1));
            }

            // Insert into database
            $stmt->execute([$type, $text, $a, $b, $c, $d, $correct, (int)$marks, $subject]);
        }

        // Redirect after successful upload
        header("Location: Create_Question.php?success=1");
        exit;
    } else {
        die(SimpleXLSX::parseError());
    }
} else {
    die("Error: No file uploaded.");
}
?>
