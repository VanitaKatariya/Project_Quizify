<?php
include '../config/db_connect.php';

$search = isset($_POST['search']) ? $_POST['search'] : '';

$sql = "SELECT id, name, mobile, email, address, points FROM students WHERE name LIKE '%$search%' OR mobile LIKE '%$search%'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn)); // Debugging SQL errors
}

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['mobile']}</td>
                <td>{$row['id']}</td>
                <td>{$row['address']}</td>
                <td>{$row['points']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No students found</td></tr>";
}
?>
