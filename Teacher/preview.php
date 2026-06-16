<?php
if (!isset($_GET['file'])) {
    die("Error: No file specified.");
}

$pdf_file = $_GET['file'];

echo "<h2>Download Your Question Paper</h2>";
echo "<a href='$pdf_file' download>Click here to download</a>";
?>
