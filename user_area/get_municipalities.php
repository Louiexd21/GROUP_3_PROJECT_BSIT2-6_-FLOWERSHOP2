<?php
include '../db_connection.php'; // Include your database connection

$province_id = isset($_GET['province_id']) ? (int)$_GET['province_id'] : 0;

$sql = "SELECT id, name FROM municipalities WHERE province_id = ? ORDER BY name";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $province_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
    }
} else {
    echo '<option value="">No municipalities available</option>';
}

$stmt->close();
$conn->close();
?>
