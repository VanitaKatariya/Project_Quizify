<?php
include '../config/db_connect.php'; // Ensure this file defines $pdo
require_once __DIR__ . '/SimpleXLSX.php'; 

use Shuchkin\SimpleXLSX;

session_start();

// Check if $pdo is defined and connected
if (!isset($pdo)) {
    die("❌ Database connection not established. Check db_connect.php.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);

    if ($fileType !== 'xlsx') {
        echo "❌ Please upload an XLSX file.";
        exit;
    }

    $xlsx = SimpleXLSX::parse($file['tmp_name']);
    if (!$xlsx) {
        echo "❌ Error parsing XLSX file.";
        exit;
    }

    $rows = $xlsx->rows();

    // Prepare the SQL query
    $stmt = $pdo->prepare("INSERT INTO true_false_questions (marks, question_text, correct_option) VALUES (?, ?, ?)");

    foreach ($rows as $row) {
        // Ensure the row has the correct number of columns (marks, question_text, correct_option)
        if (count($row) < 3) continue;

        // Execute the insert query with the correct values
        $stmt->execute([$row[0], $row[1], $row[2]]);
    }

    echo "✅ Success! True/False questions imported successfully.<br><br>";

    // ✅ Show the button before exit
    echo '<form id="pdfForm" action="generate_pdf.php" method="post">
            <button type="submit" id="downloadBtn">Download Question Paper PDF</button>
          </form>';

    echo '<script>
            document.getElementById("pdfForm").addEventListener("submit", function(event) {
                event.preventDefault(); // Prevent immediate form submission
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

// Ensure button always appears (even if the form isn't submitted)
?>
