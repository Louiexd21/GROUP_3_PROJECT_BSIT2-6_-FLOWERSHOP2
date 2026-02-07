<?php include('partials/top.php'); ?>
        <!-- MID -->
        <div class="mid">
            <div class="wrapper">
                <h1 style="text-align: center;">MANAGE ADMIN</h1>
                <br>

                
                <br>
                <br>
                <a href="add-admin.php" style="text-decoration: none;" class="btn-add">Add Admin</a>

                <table class="tbl-full">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Actions</th>

                    </tr>
                    <!--displaying the admin you add in add admin-->
                    <?php
                        $sql ="SELECT * FROM tbl_admin";
                        $res = mysqli_query($conn, $sql);
                        //checking thequery executed  or not
                        if($res==TRUE)
                        {
                            //checking row ifwehave data or not
                            $count = mysqli_num_rows($res);
                            //create avariable and assign the value
                            $sn=1;

                            //checking row num
                            if($count>0)
                            {
                                //we have data
                                while($rows=mysqli_fetch_assoc($res))
                                {
                                    //using while loop to get all the data u add
                                    //while loop will run as long we have data

                                    $id=$rows['id'];
                                    $full_name=$rows['full_name'];
                                    $username=$rows['username'];

                                    //display the value in table
                                    ?>

                                        <tr>
                                            <td><?php echo $sn++;?></td>
                                            <td><?php echo $full_name;?></td>
                                            <td><?php echo $username;?></td>
                                            <td>
                                                <a href="./update-password.php?id=<?php echo $id; ?>" style="text-decoration: none;" class="btn-update">Change Password</a>
                                                <a href="./update-admin.php?id=<?php echo $id; ?>" style="text-decoration: none;" class="btn-update">Update Admin</a>
                                                <a href=".//delete-admin.php?id=<?php echo $id; ?>" class="btn-delete">Delete Admin</a>
                                            </td>

                                        </tr>      

                                    <?php
                                }
                            }
                            else
                            {
                                //wedont have 
                            }
                        }

                    ?>

                    
                </table>
                
                
                    
                </div>
            </div>
         </div>
<?php include('partials/buttom.php'); ?>