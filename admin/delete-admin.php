<?php
    include('../db_connection.php');


    // getting the ID of admin to deleted
    $id = $_GET['id'];
    //creating sql query to delete admin
    $sql = "DELETE FROM tbl_admin WHERE id=$id";
    
    //execute query
    $res = mysqli_query($conn, $sql);

    //checking whether the query executed or not
    if($res==true)
    {
        //query executed successully and admin delte
        //echo "admin deleted";
        //create sesson to display message
        $_SESSION['delete'] = "Admin Deleted Sucessfully";
        //redirect to manage admin page after deleted
        header('location: ./manageadmin.php');
    

    }
    else
    {
        //failed to delete
        //echo "failed to delete";
        $_SESSION['delete'] = "Failed to delete admin. Please try again.";
        header('location: ./manageadmin.php');
    }

    // redirect to the manage admin if sucess or not
?>