<?php  include '../db_connection.php';
include 'partials/top.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of</title>
    <link rel="stylesheet"  href="../bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../css/admin1.css">
    <style>
        /* General Styles */
        body {
            background-color: #f7f5f2;
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        .container {
            background-color: beige;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 1200px;
            margin: 50px auto;
        }
        h1 {
            color: #e91e63;
            font-weight: bold;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(233, 30, 99, 0.5);
        }
        .table-container {
            background-color: #ffe6f1;
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #fff0f6;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 15px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #ff80ab;
            color: white;
            font-weight: bold;
        }
        td {
            color: #555;
        }
        tr:nth-child(even) {
            background-color: #ffe6f1;
        }
        tr:hover {
            background-color: #ffb3c6;
        }
        .img-fluid {
            border-radius: 50%;
            border: 2px solid #ff80ab;
            padding: 3px;
        }
        .text-danger i {
            color: #e91e63;
            transition: color 0.3s ease;
        }
        .text-danger i:hover {
            color: #d81b60;
        }
    </style>
</head>
<body>
    <div class="container pt-5">
        <h1 class="text-center">List of Users</h>
        <div class="table-responsive">
            <table class="table table-container table-bordered mt-5">
                <thead style="background-color: #ffc0cb; color: #fff;">
                    <?php 
                    $get_users = "SELECT 
                        u.user_id,
                        u.user_image,
                        u.lname,
                        u.username,
                        u.email_address,
                        u.phone_number,
                        a.barangay,
                        a.city,
                        a.province,
                        a.is_default
                    FROM user_table u
                    INNER JOIN addresses_table a ON u.user_id = a.user_id AND a.is_default = 1 AND u.role = 'user'";
                    $result = mysqli_query($conn, $get_users);
                    $row_count = mysqli_num_rows($result);
                    echo"
                    <th>No.</th>
                    <th>Profile</th>    
                    <th>Username</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Phone Number</th>
                    <th>Delete</th>
                </thead>
                <tbody class='text-light'>";
                if($row_count ==0){
                    echo "<h2 class=' table-danger  text-center mt-5'>No users yet</h2>";
                }else{
                    $number = 0;
                    while($row=mysqli_fetch_assoc($result)){
                        $user_image = $row['user_image'];
                        $user_id = $row['user_id'];
                        $lname = $row['lname'];
                        $username = $row['username'];
                        $email_address= $row['email_address'];
                        $phone_number = $row['phone_number'];
                        $barangay = $row['barangay'];
                        $municipality = $row['city'];
                        $province = $row['province'];
                        
                        $number++;
                        echo "
                <tr>
                    <td>$number</td>
                    <td><img src='../login/user_images/$user_image' class='img-fluid rounded-float shadow' height='100px' width='100px' alt=''></td>
                    <td>$username</td>
                    <td>$email_address</td>
                    <td>$barangay,$municipality,$province </td>
                    <td>$phone_number</td>
                    <td><a href='delete_user.php?user_id=$user_id' class='nav-link text-danger fs-5' onclick='return confirm(\"Are you sure you want to delete this user?\")'><i class='fa-solid fa-trash'></i></a></td>
                    </tr>
                        ";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
        </div>
<script src="../bootstrap.bundle.js"></script>
</body>
</html>
