<?php
include '../db_connection.php'; // Include your database connection

$region_id = isset($_GET['region_id']) ? (int)$_GET['region_id'] : 0;

$sql = "SELECT id, name FROM provinces WHERE region_id = ? ORDER BY name";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $region_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
    }
} else {
    echo '<option value="">No provinces available</option>';
}

$stmt->close();
$conn->close();
?>
