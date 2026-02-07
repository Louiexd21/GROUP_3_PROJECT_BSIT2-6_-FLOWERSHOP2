<?php
include 'db_connection';

session_start();
unset($_SESSION['user_id']);
unset($_SESSION['user_role']);
header('Location: ../login/index.php');
exit();

?>
