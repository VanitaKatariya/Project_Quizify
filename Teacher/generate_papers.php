<?php
session_start();
require 'TCPDF-main/tcpdf.php';
include '../config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['num_questions']) || !isset($_POST['subject'])) {
    die("Error: Invalid request.");
}

$subject = $_POST['subject'];
$num_questions = (int) $_POST['num_questions'];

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

$mcq_questions = $pdo->query("SELECT * FROM questions WHERE question_type='MCQ' AND subject='$subject' ORDER BY RAND() LIMIT $mcq_count")->fetchAll(PDO::FETCH_ASSOC);
$fill_blank_questions = $pdo->query("SELECT * FROM questions WHERE question_type='Fill in the Blanks' AND subject='$subject' ORDER BY RAND() LIMIT $fill_blank_count")->fetchAll(PDO::FETCH_ASSOC);
$true_false_questions = $pdo->query("SELECT * FROM questions WHERE question_type='True/False' AND subject='$subject' ORDER BY RAND() LIMIT $true_false_count")->fetchAll(PDO::FETCH_ASSOC);

$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetTitle("Generated Question Paper - $subject");
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Write(0, "Question Paper - $subject\n\n");

if (!empty($mcq_questions)) {
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Write(0, "Multiple Choice Questions:\n\n");
    $pdf->SetFont('helvetica', '', 12);

    foreach ($mcq_questions as $index => $question) {
        $pdf->Write(0, ($index + 1) . ". " . $question['question_text'] . "\n");
        $pdf->Write(0, "A) " . $question['option_a'] . "  B) " . $question['option_b'] . "\n");
        $pdf->Write(0, "C) " . $question['option_c'] . "  D) " . $question['option_d'] . "\n\n");
    }
}

$pdf_file = "generated_papers/question_paper_" . time() . ".pdf";
$pdf->Output($pdf_file, 'F'); 

header("Location: preview.php?file=$pdf_file");
exit;
?>
