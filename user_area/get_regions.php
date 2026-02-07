<?php
include '../db_connection.php'; // Include your database connection

$sql = "SELECT id, name FROM regions ORDER BY name";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
    }
} else {
    echo '<option value="">No regions available</option>';
}

$conn->close();
?>
