<?php include('partials/top.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
body {
    background-color: #f7f3e9; 
    font-family: 'Poppins', sans-serif; 
    color: #333;
}

.wrapper {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin: 50px auto;
    border: 1px solid #e1e1e1;
    background-image: url('https://www.transparenttextures.com/patterns/flowers.png'); 
    background-size: cover;
    background-repeat: no-repeat;
    opacity: 0.95;
    position: relative;
}

h1 {
    font-size: 2.5rem;
    color: #d32f2f;
    text-transform: uppercase;
    text-align: center;
    margin-bottom: 30px;
    font-weight: bold;
    text-shadow: 2px 2px 5px rgba(211, 47, 47, 0.3);
}

.tbl-30 {
    width: 100%;
    margin-bottom: 20px;
}

.tbl-30 td {
    padding: 10px;
    vertical-align: top;
}

.tbl-30 input[type="text"], 
.tbl-30 input[type="password"] {
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    border: 2px solid #d32f2f;
    transition: border-color 0.3s ease-in-out;
    font-size: 1rem;
}

.tbl-30 input[type="text"]:focus, 
.tbl-30 input[type="password"]:focus {
    border-color: #c62828;
    box-shadow: none;
}

.btn-add {
    background-color: gray;
    border-color: #e91e63;
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    font-size: 1.2rem;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
    box-shadow: 0 4px 8px rgba(211, 47, 47, 0.4);
    width: 100%;
}

.btn-add:hover {
    background-color: #e91e63;
    color: white;
}

@media (max-width: 768px) {
    .wrapper {
        padding: 20px;
        max-width: 100%;
    }
}
    </style>
</head>
</html>
<div class="mid">
    <div class="wrapper">
        <h1>Add Admin</h1>
        <br>

       

        <br><br>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name" placeholder="Full Name" required style="border-radius: 10px; width: 70%; height: 50;"></td>
                </tr>
                <tr>
                    <td>Username:</td>
                    <td><input type="text" name="username" placeholder="Username" required style="border-radius: 10px; width: 70%; height: 50;"></td>
                </tr>
                <tr>
                    <td>Password:</td>
                    <td><input type="password" name="password" placeholder="Password" required style="border-radius: 10px; width: 70%; height: 50;" ></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-add">
                    </td>
                </tr>
            </table>
        </form>
<?php
    
    if (isset($_POST['submit'])) {
        // Form submitted
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $password = md5($_POST['password']); // Encrypt the password

        // SQL query to insert admin
        $sql = "INSERT INTO tbl_admin SET
            full_name = '$full_name',
            username = '$username',
            password = '$password'";

        // Execute the query
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        // Check whether the query was successful
        if ($res == TRUE) {
            // Data inserted successfully
            $_SESSION['add'] = "Admin Added Successfully";
            // Redirect to manage admin page
            header("location:" . SITEURL . 'admin/manageadmin.php');
        } else {
            // Failed to insert data
            $_SESSION['add'] = "Failed to add admin.";
            // Redirect to add admin page
            header("location:" . SITEURL . 'admin/manageadmin.php');
        }
    }
?>
</div>
</div>


