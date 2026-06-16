<?php
include '../config/db_connect.php';
require_once __DIR__ . '/SimpleXLSX.php';

use Shuchkin\SimpleXLSX;

session_start();

// Check if the form was submitted via POST and the file is uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['file'];
    $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);

    // Check for correct file type (XLSX)
    if ($fileType !== 'xlsx') {
        echo "❌ Please upload a valid XLSX file.";
        exit;
    }

    // Parse the XLSX file
    $xlsx = SimpleXLSX::parse($file['tmp_name']);
    if (!$xlsx) {
        echo "❌ Error parsing XLSX file.";
        exit;
    }

    $rows = $xlsx->rows();

    // Prepare the database insert query
    $stmt = $pdo->prepare("INSERT INTO fill_blank_questions (marks, question_text, user_answer, correct_answer) VALUES (?, ?, ?, ?)");

    // Iterate through each row in the XLSX file
    foreach ($rows as $row) {
        // Ensure the row has at least 4 columns (marks, question_text, user_answer, correct_answer)
        if (count($row) < 4) continue;

        // Validate that the data is not empty
        $marks = $row[0];
        $question_text = $row[1];
        $user_answer = isset($row[2]) ? $row[2] : ''; // Optional user_answer
        $correct_answer = $row[3];

        // Skip invalid rows (missing required fields)
        if (empty($marks) || empty($question_text) || empty($correct_answer)) {
            continue;
        }

        // Insert the data into the database
        $stmt->execute([$marks, $question_text, $user_answer, $correct_answer]);
    }

    echo "✅ Success! Fill in the Blank questions imported successfully.<br><br>";

    // ✅ Show the button before exit
    echo '<form id="pdfForm" action="generate_pdf.php" method="post">
            <button type="submit" id="downloadBtn">Download Question Paper PDF</button>
          </form>';

    // ✅ JavaScript to delay redirection after button click
    echo '<script>
            document.getElementById("pdfForm").addEventListener("submit", function(event) {
                event.preventDefault(); // Stop immediate form submission
                setTimeout(function() {
                    window.location.href = "Create_Question.php"; // Redirect after 2 seconds
                }, 2000);
                event.target.submit(); // Submit the form after starting the timer
            });
          </script>';

    exit;
} else {
    echo "❌ Error: File not uploaded or incorrect method.";
}
?>
