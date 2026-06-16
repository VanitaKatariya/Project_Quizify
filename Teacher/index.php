<?php
if (!isset($_GET['file']) || empty($_GET['file'])) {
    die("No file specified.");
}

$file = $_GET['file'];
if (!file_exists($file)) {
    die("File not found.");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Preview Question Paper</title>
</head>
<body>
    <h2>Question Paper Preview</h2>
    <iframe src="<?php echo htmlspecialchars($file); ?>" width="100%" height="600px"></iframe>
    <br>
    <a href="<?php echo htmlspecialchars($file); ?>" download>Download PDF</a>
</body>
</html>
