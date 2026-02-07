<?php include('partials/top.php'); ?>
    <div class="mid">
        <div class="wrapper">
            <h1>Change Password</h1>
            <br>
            <br>

            <?php
                if(isset($_GET['id']))
                {
                    $id=$_GET['id'];

                } 
            ?>


            <form action="" method="POST">
                <table class="tbl_30">
                    <tr>
                        <td>Current Password:</td>
                        <td>
                            <input type="password" name="current_password" placeholder="Current Password" style="border-radius: 10px; width: 280px; height: 50;">

                        </td>
                    </tr>

                    <tr>
                        <td>New <br>
                        Password:</td>
                        <td>
                            <input type="password" name="new_password" placeholder="New Password" style="border-radius: 10px; width: 280px; height: 50;">

                        </td>
                    </tr>

                    <tr>
                        <td>Confirm Password:</td>
                        <td>
                            <input type="password" name="confirm_password" placeholder="Confirm Password" style="border-radius: 10px; width: 280px; height: 50;">

                        </td>
                    </tr>

                    <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Change Password" class="btn-add">
                    </td>
                </tr>
                    
                </table>

            </form>
        </div>

    </div>

<?php
    if (isset($_POST['submit'])) {
        

        //get data from form
        $id=$_POST['id'];
        $current_password = md5($_POST ['current_password']);
        $new_password = md5($_POST ['new_password']);
        $confirm_password = md5($_POST ['confirm_password']);

        //check if the  current password is EXist or not

        $sql = "SELECT * FROM tbl_admin WHERE id=$id AND password='$current_password'";

        //execute the query
        $res = mysqli_query($conn, $sql);
        if ($res==true)
        {
            //checking the data if available or not
            $count=mysqli_num_rows($res);

            if($count==1)
            {
                //user exits annd password can be changed
                //check wether the new password and confirm pass match or not
                if($new_password==$confirm_password)
                {
                    //update the password
                    $sql2 = "UPDATE tbl_admin SET
                        password='$new_password'
                        WHERE id=$id
                    ";
                    $res2 = mysqli_query($conn, $sql2);
                    //check the query if executed or not
                    if($res2==true)
                    {
                        //dissplay sucess
                       
                        $_SESSION['change-pwd'] = "Password Changed Successfully";
                        // Redirect to manage admin page
                        header("location: ./manageadmin.php");

                    }
                    else
                    {
                        //display error
                        $_SESSION['change-pwd'] = "Failed to Change";
                        // Redirect to manage admin page
                        header("location: ./manageadmin.php");
                        
                    }
                }
                else
                {
                    //redirect to manage admin page
                    $_SESSION['pwd-not-match'] = "Password Did Not Match. Please Try Again";
                    // Redirect to manage admin page
                    header("location: ./manageadmin.php");

                }
            }
            else
            {
                // users does not exist set message and redirect
                $_SESSION['user-not-found'] = "Users not found";
                // Redirect to manage admin page
                header("location: ./manageadmin.php");
            }

        }


    }

?>

<?php include('partials/buttom.php'); ?>
