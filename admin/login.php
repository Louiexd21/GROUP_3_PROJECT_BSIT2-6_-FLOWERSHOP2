<?php include('../db_connection.php'); ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Login | Ludiflex</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-image: url("../images/pic1.jpg");
    
}

.login-box {
    display: flex;
    justify-content: center;
    flex-direction: column;
    width: 440px;
    height: 480px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.319);
    border-radius: 15px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
}

.login-header {
    text-align: center;
    margin: 20px 0 40px 0;
    
}

.login-header header {
    color: #333;
    font-size: 30px;
    font-weight: 600;
}

.input-box .input-field {
    width: 100%;
    height: 60px;
    font-size: 17px;
    padding: 0 25px;
    margin-bottom: 15px;
    border-radius: 30px;
    border: none;
    box-shadow: 0px 5px 10px 1px rgba(0, 0, 0, 0.05);
    outline: none;
    transition: .3s;
}

::placeholder {
    font-weight: 500;
    color: #222;
}

.input-field:focus {
    width: 105%;
}



section {
    display: flex;
    align-items: center;
    font-size: 14px;
    color: #555;
}

#check {
    margin-right: 10px;
}

a {
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

section a {
    color: #555;
}

.input-submit {
    position: relative;
}

.submit-btn {
    width: 100%;
    height: 60px;
    background: #222;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    transition: .3s;
    color: #fff;
}

.input-submit label {
    position: absolute;
    top: 45%;
    left: 50%;
    color: #fff;
    transform: translate(-50%, -50%);
    cursor: pointer;
}

.submit-btn:hover {
    background: #000;
    transform: scale(1.05, 1);
}

.sign-up-link {
    text-align: center;
    font-size: 15px;
    margin-top: 20px;
}

.sign-up-link a {
    color: #000;
    font-weight: 600;
}
    </style>
</head>
<body class="body">
    <div class="login-box">
        <div class="login-header">
            <header>Login </header>        
    </div>  
        <?php
            if(isset($_SESSION['login'])) {
                echo $_SESSION['login'];
                unset($_SESSION['login']);
            }
            if(isset($_SESSION['no-login-message'])) {
                echo $_SESSION['no-login-message'];
                unset($_SESSION['no-login-message']);
            }
        ?>
        <br> <br>
        

        <form action="" method="POST">
        <div class="input-box">
            <input type="text" class="input-field" name="username" placeholder="Username"  required>
        </div>
        <div class="input-box">
            <input type="password" class="input-field" name="password" placeholder="Password"  required>
        </div>
        
        <div class="input-submit">
            <input type="submit" name="submit" value="Login" class="submit-btn">
        </div>
        
        </form>
       
    </div>
</body>
</html>

<?php

    //check if button cliked
    if(isset($_POST['submit']))
    {
        //process for login
        //get data from log in form
        $username =$_POST['username'];
        $password =md5($_POST['password']);

        //sql to check wether the user with username and password exist or not
        $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";

        //execute the query
        $res = mysqli_query($conn, $sql);

        //count rows to check whether the user exists or not
        $count = mysqli_num_rows($res);

        if($count==1)
        {
            //user is exists

            $_SESSION['login'] = "Login Succesful";
            $_SESSION['user']= $username; // to check the user is logged in or not and loggout will unset it

            // after the login success redirect to home dashboard
            header("location: ./index.php");

        }
        else
        {
            //user not exist 
            $_SESSION['login'] = "Username or Password Did not Match";

            // after the login failed redirect to home dashboard
            header("location: admin/login.php");
        }
    }

?>
