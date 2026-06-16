<?php
include '../config/db_connect.php';
require_once __DIR__ . '/SimpleXLSX.php'; // Path to SimpleXLSX library

use Shuchkin\SimpleXLSX;

session_start();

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
    $stmt = $pdo->prepare("INSERT INTO mcq_questions (marks, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");

    foreach ($rows as $row) {
        if (count($row) < 7) continue;

        $stmt->execute([$row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6]]);
    }

    echo "✅ Success! MCQ questions imported successfully.<br><br>";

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
