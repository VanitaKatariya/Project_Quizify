<?php
require_once 'TCPDF-main/tcpdf.php';
include '../config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['subject']) && isset($_POST['marks'])) {
    $subject = $_POST['subject'];
    $totalMarks = (int) $_POST['marks'];

    // Define question distribution
    $distribution = [
        10 => ['mcq' => 3, 'fill_blank' => 3, 'true_false' => 4],
        20 => ['mcq' => 6, 'fill_blank' => 7, 'true_false' => 7],
        25 => ['mcq' => 9, 'fill_blank' => 8, 'true_false' => 8],
        30 => ['mcq' => 10, 'fill_blank' => 10, 'true_false' => 10],
    ];

    if (!isset($distribution[$totalMarks])) {
        die("❌ Invalid marks selection.");
    }

    $questionCount = $distribution[$totalMarks];

    // Fetch questions based on type
    function fetchQuestions($pdo, $subject, $type, $limit) {
        $stmt = $pdo->prepare("
            SELECT question_type, question_text, option_a, option_b, option_c, option_d, correct_option
            FROM questions 
            WHERE subject = ? AND status = 1 AND question_type = ?
            ORDER BY RAND() LIMIT ?
        ");
        $stmt->execute([$subject, $type, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetching questions
    $mcqQuestions = fetchQuestions($pdo, $subject, 'MCQ', $questionCount['mcq']);
    $fillBlankQuestions = fetchQuestions($pdo, $subject, 'Fill in the Blanks', $questionCount['fill_blank']);
    $trueFalseQuestions = fetchQuestions($pdo, $subject, 'True/False', $questionCount['true_false']);

    if (!$mcqQuestions && !$fillBlankQuestions && !$trueFalseQuestions) {
        die("❌ No questions found for the selected subject.");
    }

    // Initialize PDF
    $pdf = new TCPDF();
    $pdf->SetCreator('Quizify');
    $pdf->SetAuthor('Quizify System');
    $pdf->SetTitle('Question Paper - ' . $subject);
    $pdf->SetMargins(10, 10, 10);
    $pdf->AddPage();
    
    // University Name & Title
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, "Vanita Vishram Women's University", 0, 1, 'C');
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, "Question Paper - $subject", 0, 1, 'C');
    
    // Date & Marks
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(90, 10, "Date: " . date('d/m/Y'), 0, 0, 'L');
    $pdf->Cell(90, 10, "Total Marks: $totalMarks", 0, 1, 'R');
    
    // Horizontal Line
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
    $pdf->Ln(5);

    // Section 1: MCQs
    if (!empty($mcqQuestions)) {
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, "Section 1: Multiple Choice Questions (MCQs)", 0, 1, 'L');
        $pdf->Ln(3);
        $pdf->SetFont('helvetica', '', 12);

        foreach ($mcqQuestions as $index => $question) {
            $pdf->MultiCell(0, 7, ($index + 1) . ". " . $question['question_text'], 0, 'L');
            $pdf->Ln(2);
            $pdf->MultiCell(0, 6, "A) " . $question['option_a'], 0, 'L');
            $pdf->MultiCell(0, 6, "B) " . $question['option_b'], 0, 'L');
            $pdf->MultiCell(0, 6, "C) " . $question['option_c'], 0, 'L');
            $pdf->MultiCell(0, 6, "D) " . $question['option_d'], 0, 'L');
            $pdf->Ln(5);
        }
    }

    // Section 2: Fill in the Blanks
    if (!empty($fillBlankQuestions)) {
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, "Section 2: Fill in the Blanks", 0, 1, 'L');
        $pdf->Ln(3);
        $pdf->SetFont('helvetica', '', 12);

        foreach ($fillBlankQuestions as $index => $question) {
            $pdf->MultiCell(0, 7, ($index + 1 + count($mcqQuestions)) . ". " . str_replace("_____", "_____", $question['question_text']), 0, 'L');
            $pdf->Ln(5);
        }
    }

    // Section 3: True/False
    if (!empty($trueFalseQuestions)) {
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, "Section 3: True/False", 0, 1, 'L');
        $pdf->Ln(3);
        $pdf->SetFont('helvetica', '', 12);

        foreach ($trueFalseQuestions as $index => $question) {
            $pdf->MultiCell(0, 7, ($index + 1 + count($mcqQuestions) + count($fillBlankQuestions)) . ". " . $question['question_text'] . " (True / False)", 0, 'L');
            $pdf->Ln(5);
        }
    }

    // Output PDF
    $pdf->Output("Question_Paper_$subject.pdf", 'D');
    exit;
} else {
    die("❌ Invalid Request!");
}
