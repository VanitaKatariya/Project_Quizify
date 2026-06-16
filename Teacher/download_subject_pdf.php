<?php
require 'TCPDF-main/tcpdf.php';
include '../config/db_connect.php';

if (isset($_GET['subject'])) {
    $subject = $_GET['subject'];

    // Fetch question distribution from selected_papers
    $stmt = $pdo->prepare("SELECT * FROM selected_papers WHERE subject = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$subject]);
    $paper = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$paper) {
        die("No selected paper found for this subject.");
    }

    $mcq_count = (int)$paper['mcq_count'];
    $fill_count = (int)$paper['fill_count'];
    $truefalse_count = (int)$paper['truefalse_count'];
    $total_marks = (int)$paper['total_marks'];

    // Fetch Questions
    $mcqQuestions = [];
    $fillBlankQuestions = [];
    $trueFalseQuestions = [];

    if ($mcq_count > 0) {
        $stmt = $pdo->prepare("SELECT question_text, option_a, option_b, option_c, option_d FROM questions WHERE subject = ? AND question_type = 'MCQ' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$subject, $mcq_count]);
        $mcqQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($fill_count > 0) {
        $stmt = $pdo->prepare("SELECT question_text FROM questions WHERE subject = ? AND question_type = 'Fill in the Blanks' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$subject, $fill_count]);
        $fillBlankQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($truefalse_count > 0) {
        $stmt = $pdo->prepare("SELECT question_text FROM questions WHERE subject = ? AND question_type = 'True/False' ORDER BY RAND() LIMIT ?");
        $stmt->execute([$subject, $truefalse_count]);
        $trueFalseQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Initialize PDF
    $pdf = new TCPDF();
    $pdf->SetCreator('Quizify');
    $pdf->SetAuthor('Quizify System');
    $pdf->SetTitle("Question Paper - $subject");
    $pdf->SetMargins(10, 10, 10);
    $pdf->AddPage();

    // University Name & Title
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, "Vanita Vishram Women's University", 0, 1, 'C');
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, "Question Paper - $subject", 0, 1, 'C');
    $pdf->Ln(3);

    // Date & Marks
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(90, 10, "Date: " . date('d/m/Y'), 0, 0, 'L');
    $pdf->Cell(90, 10, "Total Marks: $total_marks", 0, 1, 'R');
    $pdf->Ln(5);

    // Bottom Divider
    $pdf->Cell(0, 0, "", "T", 1, 'C'); // Adds a horizontal line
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
            $pdf->MultiCell(0, 7, ($index + 1 + count($mcqQuestions)) . ". " . $question['question_text'], 0, 'L');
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
            $pdf->MultiCell(0, 7, ($index + 1 + count($mcqQuestions) + count($fillBlankQuestions)) . ". " . $question['question_text'], 0, 'L');
            $pdf->Ln(5);
        }
    }

    // Output PDF
    $filename = "Question_Paper_$subject.pdf";
    $pdf->Output($filename, 'D'); // 'D' forces download
    exit;
}
?>
