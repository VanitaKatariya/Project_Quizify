<?php
session_start();
require_once 'TCPDF-main/tcpdf.php'; // Include TCPDF library
require '../config/db_connect.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['num_questions'])) {
    die("Error: Invalid request.");
}

$num_questions = (int) $_POST['num_questions'];
if ($num_questions <= 0) {
    die("Error: Invalid number of questions selected.");
}

// Define category-wise distribution
$distribution = [
    10 => ['mcq' => 3, 'fill_blank' => 3, 'true_false' => 4],
    20 => ['mcq' => 6, 'fill_blank' => 7, 'true_false' => 7],
    25 => ['mcq' => 9, 'fill_blank' => 8, 'true_false' => 8],
    30 => ['mcq' => 10, 'fill_blank' => 10, 'true_false' => 10],
];

if (!isset($distribution[$num_questions])) {
    die("Error: Invalid selection.");
}

$mcq_count = $distribution[$num_questions]['mcq'];
$fill_blank_count = $distribution[$num_questions]['fill_blank'];
$true_false_count = $distribution[$num_questions]['true_false'];

// Fetch questions from the database
$mcq_questions = $pdo->query("SELECT * FROM questions WHERE question_type='MCQ' ORDER BY RAND() LIMIT $mcq_count")->fetchAll(PDO::FETCH_ASSOC);
$fill_blank_questions = $pdo->query("SELECT * FROM questions WHERE question_type IN ('Fill in the Blanks', 'FillintheBlanks') ORDER BY RAND() LIMIT $fill_blank_count")->fetchAll(PDO::FETCH_ASSOC);
$true_false_questions = $pdo->query("SELECT * FROM questions WHERE question_type='True/False' ORDER BY RAND() LIMIT $true_false_count")->fetchAll(PDO::FETCH_ASSOC);

if (count($mcq_questions) < $mcq_count || count($fill_blank_questions) < $fill_blank_count || count($true_false_questions) < $true_false_count) {
    die("Error: Not enough questions available in the database.");
}

// Create PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle("Generated Question Paper");
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Write(0, "Generated Question Paper\n\n");
$pdf->SetFont('helvetica', '', 12);

// Section 1: MCQs
if (!empty($mcq_questions)) {
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(0, "Multiple Choice Questions (MCQs):\n\n");
    $pdf->SetFont('helvetica', '', 12);
    
    foreach ($mcq_questions as $index => $question) {
        $pdf->Write(0, ($index + 1) . ". " . $question['question_text'] . "\n");
        $pdf->Write(0, "A) " . $question['option_a'] . "  B) " . $question['option_b'] . "\n");
        $pdf->Write(0, "C) " . $question['option_c'] . "  D) " . $question['option_d'] . "\n\n");
    }
}

// Section 2: Fill in the Blanks
if (!empty($fill_blank_questions)) {
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(0, "Fill in the Blanks:\n\n");
    $pdf->SetFont('helvetica', '', 12);

    foreach ($fill_blank_questions as $index => $question) {
        $pdf->Write(0, ($index + 1) . ". " . str_replace("____", "____ (Fill the blank)", $question['question_text']) . "\n\n");
    }
}

// Section 3: True/False
if (!empty($true_false_questions)) {
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(0, "True/False Questions:\n\n");
    $pdf->SetFont('helvetica', '', 12);

    foreach ($true_false_questions as $index => $question) {
        $pdf->Write(0, ($index + 1) . ". " . $question['question_text'] . " (True / False)\n\n");
    }
}

// Save the PDF file on the server
$pdf_file = "generated_papers/question_paper_" . time() . ".pdf";
$pdf->Output($pdf_file, 'F'); 

// Redirect to the preview page
header("Location: preview.php?file=$pdf_file");
exit;
?>
