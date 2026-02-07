<?php
include '../../db_connection.php'; // Your database connection

$municipality_id = $_GET['municipality_id'];

$query = "SELECT id, name FROM barangays WHERE municipality_id = $municipality_id";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
}
?>
