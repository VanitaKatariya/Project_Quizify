<?php
include '../config/db_connect.php';

$search = isset($_POST['search']) ? $_POST['search'] : '';

// Fetch teacher data with search functionality
$query = "SELECT name, mobile, id, address, join_date FROM teachers 
          WHERE name LIKE ? OR mobile LIKE ? OR id LIKE ? 
          ORDER BY join_date DESC";
$stmt = $pdo->prepare($query);
$searchParam = "%{$search}%";
$stmt->execute([$searchParam, $searchParam, $searchParam]);
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($teachers) > 0) {
    echo '<table border="1" width="100%" cellspacing="0" cellpadding="10">
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>MOBILE NO.</th>
                    <th>ID</th>
                    <th>ADDRESS</th>
                    <th>JOIN DATE</th>
                </tr>
            </thead>
            <tbody>';
    foreach ($teachers as $teacher) {
        $joinDate = strtotime($teacher['join_date']);
        $today = strtotime(date("Y-m-d"));
        $daysPassed = floor(($today - $joinDate) / (60 * 60 * 24)); // Convert seconds to days

        echo '<tr>
                <td>' . htmlspecialchars($teacher['name']) . '</td>
                <td>' . htmlspecialchars($teacher['mobile']) . '</td>
                <td>' . htmlspecialchars($teacher['id']) . '</td>
                <td>' . htmlspecialchars($teacher['address']) . '</td>
                <td>' . htmlspecialchars(date("d M, Y", $joinDate)) . 
                ' <span style="color: blue;">(' . $daysPassed . ' days ago)</span></td>
              </tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<p style="text-align:center;">No teachers found.</p>';
}
?>
