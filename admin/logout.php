<?php
    include('../db_connection.php');
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_role']);
    header("location: ../login/index.php");
    exit();

    //redirect to the login page


?>