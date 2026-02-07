<?php
include '../../db_connection.php'; 

$query = "SELECT id, name FROM regions";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
}
?>
