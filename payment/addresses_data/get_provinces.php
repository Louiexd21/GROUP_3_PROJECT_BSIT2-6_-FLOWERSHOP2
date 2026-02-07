<?php
include '../../db_connection.php'; // Your database connection'


$region_id = $_GET['region_id'];

$query = "SELECT id, name FROM provinces WHERE region_id = $region_id";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
}
?>
