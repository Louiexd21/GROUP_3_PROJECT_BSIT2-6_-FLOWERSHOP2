<?php
include '../../db_connection.php'; // Your database connection

$province_id = $_GET['province_id'];

$query = "SELECT id, name FROM municipalities WHERE province_id = $province_id";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
}
?>
