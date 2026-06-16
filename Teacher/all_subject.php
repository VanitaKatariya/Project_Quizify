<?php
// session_start();
include '../config/db_connect.php';

// Fetch unique subjects from the database
$subjectsQuery = $pdo->query("SELECT DISTINCT subject FROM questions WHERE status = 1 ORDER BY subject ASC");
$subjects = $subjectsQuery->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Questions PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            /* display: flex; */
            /* justify-content: center; */
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        h2 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            text-align: left;
        }

        select {
            width: 100%;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        button {
            /* background-color: #007bff; */
            color: white;
            border: none;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            /* background-color: #0056b3; */
        }
    </style>
</head>
<body>

    <div class="container">
        <h2 style="font-weight: bold; color: black;">Select Subject & Marks</h2>
        
        <form action="download_pdf.php" method="POST">
            <label for="subject">Select Subject:</label>
            <select name="subject" id="subject" required>
                <option value="">-- Select Subject --</option>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= htmlspecialchars($subject) ?>"><?= htmlspecialchars($subject) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="marks">Select Total Marks:</label>
            <select name="marks" id="marks" required>
                <option value="">-- Select Marks --</option>
                <option value="10">10 Marks</option>
                <option value="20">20 Marks</option>
                <option value="25">25 Marks</option>
                <option value="30">30 Marks</option>
            </select>

            <button style=" background:  #E7A811;" type="submit">Download PDF</button>
        </form>
    </div>

</body>
</html>
