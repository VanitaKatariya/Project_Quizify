<?php
include '../config/db_connect.php';

$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

// Fetch student data with search functionality
$query = "SELECT * FROM students WHERE name LIKE ? OR mobile LIKE ? OR id LIKE ? ORDER BY admission_date DESC";
$stmt = $pdo->prepare($query);
$searchParam = "%{$searchTerm}%";
$stmt->execute([$searchParam, $searchParam, $searchParam]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($students) > 0) {
    echo '<table border="1" width="100%" cellspacing="0" cellpadding="10">
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>MOBILE NO.</th>
                    <th>UID</th>
                    <th>ADDRESS</th>
                    <th>ADMISSION DATE</th>
                </tr>
            </thead>
            <tbody>';
    foreach ($students as $student) {
        $admissionDate = strtotime($student['admission_date']);
        $today = strtotime(date("Y-m-d"));
        $daysPassed = ($today - $admissionDate) / (60 * 60 * 24); // Convert seconds to days

        echo '<tr>
                <td>' . htmlspecialchars($student['name']) . '</td>
                <td>' . htmlspecialchars($student['mobile']) . '</td>
                <td>' . htmlspecialchars($student['id']) . '</td>
                <td>' . htmlspecialchars($student['address']) . '</td>
                <td>' . htmlspecialchars(date("d M, Y", $admissionDate)) . 
                ' (<span style="color: blue;">' . intval($daysPassed) . ' days ago</span>)</td>
              </tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<p style="text-align:center;">No students found.</p>';
}
?>
