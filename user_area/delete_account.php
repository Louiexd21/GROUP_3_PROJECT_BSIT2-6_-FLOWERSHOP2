<?php 
include '../db_connection.php';
session_start();
if (isset($_POST['confirm_delete'])) {

    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM user_table WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        
        session_destroy();  
        header("Location: ../index.php");  
        exit();
    } else {
        echo "<div class='php-error'>Error deleting account: " . $conn->error . "</div>";
    }

    $stmt->close();
}
?>