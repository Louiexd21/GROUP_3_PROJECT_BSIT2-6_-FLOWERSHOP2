<?php
    
    // check the user is logged in or not
    if(!isset($_SESSION['user']))// if user session isnot set

    {
        // user is not logged in
        //redirect to log in page with message
        $_SESSION['no-login-message'] = "please login to access admin panel ";

        //redirect to login page
        // header("location:" . SITEURL . 'admin/login.php');
        header("location: admin/login.php");

    }

?>