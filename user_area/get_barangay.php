<?php
include '../db_connection.php'; // Include your database connection

$municipality_id = isset($_GET['municipality_id']) ? (int)$_GET['municipality_id'] : 0;

$sql = "SELECT id, name FROM barangays WHERE municipality_id = ? ORDER BY name";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $municipality_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
    }
} else {
    echo '<option value="">No barangays available</option>';
}

$stmt->close();
$conn->close();
?>
