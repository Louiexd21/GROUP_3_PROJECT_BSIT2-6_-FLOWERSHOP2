<?php include('partials/top.php'); ?>
<link rel="stylesheet" href="update-category.css">
<div class="mid">
    <div class="wrapper">
        <h1>Update Category</h1>
        <br>
        <?php

            if(isset($_GET['id']))
            {
                $id = $_GET['id'];
                $sql = "SELECT * FROM tbl_category WHERE id=$id";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                if($count==1)
                {
                    $row = mysqli_fetch_assoc($res);
                    $title = $row['title'];
                    $current_image = $row['image_name'];
                    $featured = $row['featured'];
                    $active = $row['active'];
                    


                }
                else
                {   
                    $_SESSION['no-category-found'] = "No Category Found";
                    header('location: ./manage-cateogry.php');
                }

            }
            else
            {
                header("location: ./manage-cateogry.php");
            }

        ?>

        <br>
        <form action="" method="POST" enctype="multipart/form-data">
        <table class="tbl-30">
            <tr>
                <td>Title:</td>
                <td>
                    <input type="text" name="title" value="<?php echo $title;?>"  required style="border-radius: 10px; width: 70%; height: 50;">
                </td>
            </tr>

            <tr>
                <td>Current Image:</td>
                <td>
                    <?php
                        if($current_image !="")
                        {
                            ?>
                            <img src=" ./images/category/<?php echo $current_image; ?>" width="100px";>
                            <?php
                        }
                        else
                        {
                            echo"Image Not Added";
                        }
                    ?>
                </td>

            </tr>

            <tr>
                <td>New Image:</td>
                <td>
                    <input type="file" name="image" >
                </td>

            </tr>

            <tr>
                <td>Featured:</td>
                <td>
                    <input type="radio" name="featured" value="Yes" <?php if (isset($featured) && $featured == "Yes") { echo "checked"; } ?>>Yes
                    <input type="radio" name="featured" value="No" <?php if (isset($featured) && $featured == "No") { echo "checked"; } ?>>No

                </td>

            </tr>

            <tr>
                <td>Active:</td>
                <td>
                    <input type="radio" name="active" value="Yes" <?php if (isset($active) && $active == "Yes") { echo "checked"; } ?>>Yes
                    <input type="radio" name="active" value="No" <?php if (isset($active) && $active == "No") { echo "checked"; } ?>>No
                </td>

            </tr>

            <tr>
                <td>
                    <input type="hidden" name="current_image" value="<?php echo $current_image;?>">
                    <input type="hidden" name="id" value="<?php echo $id;?>">
                <input type="submit"  name="submit" value="Update Category" class="btn-add">
                </td>
            </tr>

            

            
            

        </table>
        </form>
        <?php
            if(isset($_POST['submit']))
            {
                //get the values from form
                $id = $_POST['id'];
                $title = $_POST['title'];
                $current_image = $_POST['current_image'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];

                //Upadating new image
                if(isset($_FILES['image']['name']))
                {
                    $image_name = $_FILES['image']['name'];

                    //cehck if the image is available
                    if($image_name !="")
                    {
                        $ext = end(explode('.', $image_name));

                        //rename the image
                        $image_name ="flower".rand(000,999).'.'.$ext;
                        

        
                        $source_path =$_FILES['image']['tmp_name'];

                        $destination_path = "../images/category/".$image_name;

                        //upload the image
                        $upload = move_uploaded_file($source_path, $destination_path);

                        


                        //check the image is upload or not

                        // if the imagge not uploaded its til stopp the process and redicrect with error messggae
                        if($upload==false)
                        {
                            //set  message
                            $_SESSION['upload']  = "Failed to upload image";
                            //redirect to add category page

                            header("location: ./manage-category.php");
                            //stop the process
                            die();
                        }
                        if($image_name==false)
                        {
                            $remove_path ="../images/category/".$current_image;
                            $remove = unlink($remove_path);
    
                            if($remove==false)
                            {
                                $_SESSION['failed-remove'] ="failed to remove";
                                header("location: ./manage-category.php");
                                die();// stop the process
                            }
    
                        }
                       
                    }
                    else
                    {
                        $image_name = $current_image;
                    }
                }
                else
                {
                    $image_name = $current_image;
                }

                //update the database
                $sql2 = "UPDATE tbl_category SET
                    title = '$title',
                    image_name = '$image_name',
                    featured = '$featured',
                    active = '$active'
                    WHERE id=$id

                    
                ";
                //excute
                $res2 = mysqli_query($conn, $sql2);


                if($res2==true)
                {
                    $_SESSION['update'] = "Update Successfully";
                    header("location: ./manage-cateogry.php");
                }
                else
                {
                    $_SESSION['update'] = "Update failed";
                    header("location: .//manage-cateogry.php");
                }
            }


        ?>
    </div>
</div>

<?php include('partials/buttom.php'); ?>