<?php include('partials/top.php'); ?>
<link rel="stylesheet" href="update-admin.css">
<div class="mid">
    <div class="wrapper">
        <h1>Update Admin</h1>
        <br>
        <?php
            //get the id of selected admin
            $id=$_GET['id'];

            //create sql query to get the details
            $sql="SELECT * FROM tbl_admin WHERE id=$id" ;

            //execute the query
            $res=mysqli_query($conn, $sql);

            //check the query is executed or not
            if($res==true)
            {
                //check the data is available or not
                $count = mysqli_num_rows($res);
                //checking if we have data or not
                if($count==1)
                {
                    //get the details in database
                    //echo "admin avaible: <br><br> what do you want to update your admin info? ";

                    $row=mysqli_fetch_assoc($res);

                    $full_name = $row['full_name'];
                    $username =$row['username'];
                }
                else
                {
                    //redirect to manage admn page
                    header("location: ./manageadmin.php");
                }
            }
        

        ?>

        <br>
        <br>
        <form action="" method="POST">

            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name" placeholder="Full Name" value="<?php echo $full_name; ?>" required style="border-radius: 10px; width: 70%; height: 50;"></td>
                </tr>
                <tr>
                    <td>Username:</td>
                    <td><input  type="text" name="username" placeholder="Username" value="<?php echo $username; ?>" required style="border-radius: 10px; width: 70%; height: 50;"></td>
                </tr>
              
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id;?>">
                        <input  type="submit" name="submit" value="Update Admin" class="btn-update">
                    </td>
                </tr>   

            </table>

        </form>
    </div>
</div>
<?php
    
    //checking if submit button is cliked or not
    if(isset($_POST['submit']))
    {
        //get all the values from form to updatte
        $id = $_POST['id'];
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];

        //create query to update admin
        $sql = "UPDATE tbl_admin SET
        full_name = '$full_name',
        username = '$username'
        WHERE id='$id'
         ";
        
        //execute the query
        $res = mysqli_query($conn, $sql);

        //check the query executed or not
        if($res==true)
        {
            //query executed
            $_SESSION['update'] = " Update Successfully";
            //redirect to manage admin page
            header("location: ./manageadmin.php");
        }
        else
        {
            //failed to execute
            $_SESSION['update'] = "Failed to Update";
            //redirect to manage admin page
            header("location: ./manageadmin.php");
        }
    }
?>

<?php include('partials/buttom.php'); ?>