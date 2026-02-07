<?php
session_start();
include('../db_connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup and Login Form</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../bootstrap.min.css">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Kaisei+Tokumin:wght@400;500;700&family=Poppins:wght@300;400;500&display=swap');

:root{
    --lg-font: 'Kaisei Tokumin', serif;
    --sm-font: 'Poppins', sans-serif;
    --pink: #e5345b;
}

/* navbar */
.navbar{
    -webkit-box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
            box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
    background: linear-gradient(to left,cyan , pink );
}
.navbar-brand img{
    width: 90px;
}
.nav-link:hover{
    color: var(--pink)!important;
}
.nav-item{
    border-bottom: 0.5px solid rgba(0, 0, 0, 0.05);
}
.nav-item a{
  font-size: 20px;
}

</style>
<body>
    <!-- navbar -->
    <nav class = "navbar navbar-expand-lg navbar-light bg-white py-2 fixed-top">
      <div class = "container-fluid">
            <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "index.html">
                <img src = "../images/flower-logo.png" alt = "site icon">
            </a>
            <form  action="../search_product.php" class="d-flex mt-2 order-lg-2">
                    <input type="search" class="form-control me-2" placeholder="Search" arial-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
            <div class = "order-lg-2 nav-btns">
                <a href="">
                    <button type = "button" class = "btn position-relative">
                        <i class = "fa fa-shopping-cart"></i>
                    </button>
                </a>
                <a href="./user_area/user_dashboard.php#orders">
                    <button type = "button" class = "btn position-relative">
                        <i class = "fa fa-heart"></i>
                    </button>
                </a>
                <a href="user_area/user_dashboard1.php">
                    <button type = "button" class = "btn position-relative">
                        <i class="fa fa-user"></i>
                    </button>
                </a>
            </div>

            <button class = "navbar-toggler border-0" type = "button" data-bs-toggle = "collapse" data-bs-target = "#navMenu">
                <span class = "navbar-toggler-icon"></span>
            </button>

            <div class = "collapse navbar-collapse order-lg-1" id = "navMenu">
                <ul class = "navbar-nav mx-auto text-center">
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "#header">home</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "#collection">collection</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "#special">specials</a>
                    </li>
                    <li class = "nav-item px-2 py-2 border-0">
                        <a class = "nav-link text-uppercase text-dark" href = "#popular">popular</a>
                    </li>                   
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "#about">about us</a>
                    </li>
                    <div class="dropdown show mt-2">
                        <a class="btn btn-secondary dropdown-toggle" href="./project/index.php" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Products
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                          <a class="dropdown-item" href="#">Action</a>
                          <a class="dropdown-item" href="#">Another action</a>
                          <a class="dropdown-item" href="#">Something else here</a>
                        </div>
                      </div>
                </ul>
            </div>
      </div>
    </nav>

  <div class="container d-flex justify-content-center align-items-center min-vh-100" style="margin-top: 60px">
    <div class="row justify-content-center w-100">
        <div class="main col-12 col-sm-8 col-md-6 col-lg-4 p-4">
        <input type="checkbox" id="chk">
        <div class="signup">
            <form action="" method="post" enctype="multipart/form-data">
              <input type="hidden" name="form_type" value="signup">
              <div class="heads">
                <label for="chk">Sign up</label>
              </div>
                <label for="fname">First Name</label>
                <input type="text" name="fname" placeholder="First Name" required="">
                <label for="lname">Last Name</label>
                <input type="text" name="lname" placeholder="Last Name" required="">
                <label for="username">Username</label>
                <input type="text" name="username" placeholder="Username" required="">
                <label for="phone">Phone Number</label>
                <input type="tel" name="phone" placeholder="Phone Number" required="">
                <label for="email">Email Address</label>
                <input type="email" name="email" placeholder="Email Address" required="">
                <label for="profile">Profile Picture</label>
                <input type="file" name="user_image" accept="image/*" required="">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Password" required="">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required="">
                <div class="log">
                <button type="submit">Sign up</button>
                </div>
            </form>
        </div>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['form_type'] === 'signup') {
            $fname = $_POST['fname'];
            $lname = $_POST['lname'];
            $username = $_POST["username"];
            $phone_number = $_POST['phone'];
            $email = $_POST['email'];
            $user_image = $_FILES['user_image']['name'];
            $user_image_tmp = $_FILES['user_image']['tmp_name'];
            $password = $_POST["password"];
            $confirm_password = $_POST["confirm_password"];

            if ($password !== $confirm_password) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                              Passwords do not match!
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $select_query = "SELECT * FROM `user_table` WHERE username = ? OR email_address = ?";
                $stmt = $conn->prepare($select_query);
                $stmt->bind_param("ss", $username, $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if($result->num_rows > 0){
                  echo "<script>alert('Username and email already exist')</script>";
                }else{
                  move_uploaded_file($user_image_tmp, "./user_images/$user_image");

                  $sql = "INSERT INTO user_table (fname, lname, username, phone_number, email_address, user_image, password) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
                  $stmt = $conn->prepare($sql);
                  $stmt->bind_param("sssssss", $fname, $lname, $username, $phone_number, $email, $user_image, $hashed_password);

                  if ($stmt->execute()) {
                    echo '<script>alert("Registered Successfully!")</script>';
                  } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                  Error: ' . $conn->error . '
                                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>';
                  }
                }
            }
        }
        ?>

        <div class="login">
            <form action="" method="post">
              <input type="hidden" name="form_type" value="login">
              <div class="headl" id="log">
                <label for="chk">Login</label>
              </div>
              <label for="email">Email or Username</label>
                <input type="text" name="email_login" placeholder="Email Or Username" required="">
                <label for="password">Password</label>
                <input type="password" name="password_login" placeholder="Password" required="">
                <div class="log">
                <button type="submit">Login</button>
                <button type="reset">Reset</button>
                </div>
                <p>Don't have account <a href="#" onclick="toggleForms()">Create account</a></p>
            </form>
        </div>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['form_type'] === 'login') {
            $email = $_POST['email_login'];
            $password = $_POST['password_login'];

            $sql = "SELECT * FROM user_table WHERE email_address = ? OR username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $email, $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user_id'] = $row['user_id'];
                    error_log('User ID set in session: ' . $_SESSION['user_id']);
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> Login successful. Welcome back!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                    echo '<script>
                            setTimeout(function(){
                                window.location.href = "../index.php";
                            }, 3000);
                          </script>';
                } else {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> Invalid password. Please try again.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
            } else {
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Warning!</strong> No user found with that email or username.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }

            $stmt->close();
            $conn->close();
        }
        ?>
    </div>
  </div>

  <script src="../bootstrap.min.js"></script>
  <script>
      function toggleForms() {
          document.getElementById('chk').checked = !document.getElementById('chk').checked;
      }
  </script>
</body>
</html>
