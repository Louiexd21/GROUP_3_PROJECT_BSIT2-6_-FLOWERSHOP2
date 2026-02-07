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
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class = "navbar navbar-expand-lg navbar-light bg-white py-2 fixed-top">
        <div class = "container-fluid">
        <?php
            // Fetch user details
            $sql = "SELECT username FROM user_table WHERE user_id=?";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                die('Prepare failed: ' . $conn->error);
            }
            
            $stmt->bind_param("i",  $_SESSION['user_id']);
            $stmt->execute();
            $user_result = $stmt->get_result();
            $user = $user_result->fetch_assoc();
            $stmt->close();

             if(!isset($_SESSION['user_id'])){
                echo "
                <a href='../login/index.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome Guest</a>
            ";
            }else{
                echo "
                <a href='../user_area/user_dashboard1.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome ". htmlspecialchars($user['username']) ."</a>
            ";
            } 
            ?>
            <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "../index.php#header">
                <img src = "../Cart_page/logo1.png" alt = "site icon">
            </a>
            
            <!-- <form  action="search_product.php" class="d-flex mt-2 order-lg-2">
                    <input type="search" class="form-control me-2" placeholder="Search" arial-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light h-0" name="search_data_product" >
                </form> -->
            <div class = "order-lg-2 nav-btns">
                <a href="../Cart_page/cart.php">
                    <button type = "button" class = "btn position-relative">
                        <i class = "fa fa-shopping-cart"></i>
                        <?php
                        if (isset($_SESSION['user_id'])) {
                            $user_id = $_SESSION['user_id'];
                            $cart_count_query = "SELECT COUNT(*) AS count FROM cart WHERE user_id = ?";
                            $stmt = $conn->prepare($cart_count_query);
                            $stmt->bind_param('i', $user_id);
                            $stmt->execute();
                            $count_result = $stmt->get_result();
                            $count_row = $count_result->fetch_assoc();
                            $cart_count = $count_row['count'];
                        } else {
                            $cart_count = 0;
                        }
                        ?>
                        <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $cart_count; ?></span>
                    </button>
                </a>
                <a href="../index.php#testimonials">
                    <button type = "button" class = "btn position-relative">
                        <i class = "fa fa-heart"></i>
                    </button>
                </a>
                <a href="../user_area/user_dashboard1.php">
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
                        <a class = "nav-link text-uppercase text-dark" href = "../index.php#header">home</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "../index.php#collection">collection</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "../index.php#special">specials</a>
                    </li>
                    <li class = "nav-item px-2 py-2 border-0">
                        <a class = "nav-link text-uppercase text-dark" href = "../index.php#popular">popular</a>
                    </li>                   
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "../index.php#about">about us</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "../project/index.php">Products</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

  <div class="container d-flex justify-content-center align-items-center min-vh-100" style="margin-top: 200px;">
    <div class="row justify-content-center w-100">
        <div class="main col-12 col-sm-8 col-md-6 col-lg-4 p-4">
        <input type="checkbox" id="chk" style="display: none;" <?php echo (!isset($_GET['form']) || $_GET['form'] == 'login') ? 'checked' : ''; ?>>

        <div class="signup">
            <form action="" method="post" enctype="multipart/form-data">
              <input type="hidden" name="form_type" value="signup">
              <div class="heads">
                <label for="chk">Sign up</label>
              </div>
                <label for="fname">First Name</label>
                <input type="text" name="fname" placeholder="First Name" required="" style="margin-left: 40px;">
                <label for="lname">Last Name</label>
                <input type="text" name="lname" placeholder="Last Name" required="" style="margin-left: 40px;">
                <label for="username">Username</label>
                <input type="text" name="username" placeholder="Username" required=""  style="margin-left: 40px;">
                <label for="phone">Phone Number</label>
                <input type="tel" name="phone" placeholder="Phone Number" maxlength="11" required=""  style="margin-left: 40px;">
                <label for="email">Email Address</label>
                <input type="email" name="email" placeholder="Email Address" required=""  style="margin-left: 40px;">
                <label for="profile">Profile Picture</label>
                <input type="file" name="user_image" accept="image/*" required=""  style="margin-left: 40px;">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Password" required="" minlength="8"  style="margin-left: 40px;">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required=""  style="margin-left: 40px;">
                <label for="role">Register as:</label>
                <select class="mt-2 mb-2" name="role" required="" style="width:53%; border-radius:50px;">
                  <option value="user">User</option>
                  <option value="admin">Admin</option>
                </select>
                <label for="terms">Terms and Condition: </label>
                <div class="d-flex justify-content-start align-items-center d-inline-flex">
                   <input type="checkbox" name="terms" id="terms" required style="height:30px;">
                  <button type="button" name="terms" id="terms" class="btn btn-primary mb-1 mx-2" data-bs-toggle="modal" data-bs-target="#termsModal"><span class="mb-2">read</span></button>
                </div>
                <div class="log">
                  <button type="submit">Sign up</button>
                </div>
                <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                    <button type="button" class="btn-close"  data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    <h4>Introduction</h4>
                    <p>
                        Welcome to Blooms. By accessing and using this site, you agree to comply with and be bound by the following terms and conditions.
                    </p>
                    <h4>1.Registration and Account</h4>
                    <p><strong>1.1 Eligibility:</strong> To register on our Site, you must be at least 18 years old or have the consent of a parent or guardian. By registering, you confirm that you meet these eligibility requirements.</p>
                   <p><strong>1.2 Account Information:</strong> When you register, you will provide us with certain personal information. You agree to provide accurate, current, and complete information and to keep this information updated.   <p>
                    <p><strong>1.3 Account Security:</strong> You are responsible for maintaining the confidentiality of your account information and for all activities that occur under your account. If you suspect any unauthorized use of your account, please contact us immediately.</p>
                    <h4>2. Ordering</h4>
                    <p>2.1 Order Placement: By placing an order through our Site, you make an offer to purchase the products in your cart. All orders are subject to availability and acceptance by us.</p>
                       <p><strong>2.2 Pricing and Payment:</strong> Prices for products are displayed on our Site. We accept various forms of payment as indicated at checkout. Prices may be subject to change, and we reserve the right to modify pricing as needed.</p>
                        <p><strong>2.3 Order Confirmation:</strong> You will receive an email confirmation once your order is placed. This confirmation will include the details of your order and a tracking number if applicable.
                        <p><strong>2.4 Cancellation and Returns:</strong> Orders may be subject to cancellation or modification based on our return policy. Please refer to our [Return Policy] for details on how to return or cancel an order.</p>
                    <h4>3. Data Collection and Use</h4>
                    <p> <strong>3.1 Personal Data:</strong> We collect personal information that you provide to us, such as your name, email address, phone number, and payment information. This data is used to process orders, provide customer support, and improve our services.</p>
                    <p><strong>3.2 Data Protection:</strong> We are committed to protecting your personal information. We use industry-standard security measures to safeguard your data. However, no method of transmission over the Internet or electronic storage is 100% secure.</p>
                    <p><strong>3.3 Third-Party Disclosure:</strong>We do not sell, trade, or otherwise transfer your personal information to outside parties, except as necessary to fulfill your orders or comply with legal requirements.</p>
                    <h4>4. Intellectual Property</h4>
                    <p><strong>4.1 Content: </strong>All content on our Site, including text, images, logos, and trademarks, is the property of Blooms or its licensors and is protected by copyright, trademark, and other intellectual property laws.</p>
                    <p><strong>4.2 Use Restrictions: </strong>You may not use our content for commercial purposes without obtaining permission from us. Unauthorized use of our content may result in legal action.</p>
                    <h4>5. Limitation of Liability</h4>
                    <p><strong>5.1 Disclaimer: </strong>: Our Site and its contents are provided "as is" without warranties of any kind. We do not guarantee that our Site will be error-free or uninterrupted.</p>
                    <p><strong>5.2 Limitation:</strong> In no event shall Blooms be liable for any indirect, incidental, or consequential damages arising from your use of our Site or products.</p>
                    <h4>6. Changes to Terms</h4>
                    <p>We reserve the right to update or modify these Terms at any time. Any changes will be posted on this page, and your continued use of our Site constitutes your acceptance of the revised Terms.</p>
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary"  id="agreeButton">I Agree</button>
                </div>
            </div>
        </div>
    </div>

            </form>
        </div>

        <?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['form_type'] === 'signup') {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $username = trim($_POST["username"]);
    $phone_number = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $user_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);
    $role = $_POST['role'];  // Get the selected role

    if ($password !== $confirm_password) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      Passwords do not match!
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $select_query = "SELECT * FROM user_table WHERE username = ? OR email_address = ?";
        $stmt = $conn->prepare($select_query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){
          echo "<script>alert('Username or email already exists. Please log in.');</script>";
          echo '<script>
                  setTimeout(function(){
                      document.getElementById("chk").checked = true;
                  }, 500); 
                </script>';
        } else {
          move_uploaded_file($user_image_tmp, "./user_images/$user_image");

          $sql = "INSERT INTO user_table (fname, lname, username, phone_number, email_address, user_image, password, role) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";  // Added role in the query
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("ssssssss", $fname, $lname, $username, $phone_number, $email, $user_image, $hashed_password, $role);  // Added role in the parameters

          if ($stmt->execute()) {
            echo '<script>alert("Registered Successfully! Please log in.")</script>';
            echo '<script>
                    setTimeout(function(){
                        document.getElementById("chk").checked = true;
                    }, 500); 
                  </script>';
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
                <input type="text" name="email_login" placeholder="Email Or Username" required=""  style="margin-left: 40px;">
                <label for="password">Password</label>
                <input type="password" name="password_login" placeholder="Password" required=""  style="margin-left: 40px;">
                <p><a href="forgot_password.php">Forgot Password?</a></p>
                <div class="log">
                <button type="submit">Login</button>
                <button type="reset">Reset</button>
                <p>Don't have account <a href="#" onclick="toggleForms()">Create account</a></p>
                </div>
            </form>
        </div>
        <div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-labelledby="loginSuccessModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="loginSuccessModalLabel">Success</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    Login Successful! Redirecting to the home page...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div></div>
        <?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['form_type'] === 'login') {
    $email_or_username = trim($_POST['email_login']);
    $password = trim($_POST['password_login']);

    $sql = "SELECT * FROM user_table WHERE email_address = ? OR username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo "<script>alert('Failed to prepare statement.')</script>";
        exit();
    }

    $stmt->bind_param("ss", $email_or_username, $email_or_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_hash = $row['password'];

        if (password_verify($password, $stored_hash)) {
            if ($row['role'] === 'admin') {
                $_SESSION['admin_id'] = $row['user_id'];
                $_SESSION['admin_role'] = $row['role'];
                echo '<script>
                        setTimeout(function(){
                            window.location.href = "../admin/index.php";
                        }, 2000);
                      </script>';
            } elseif ($row['role'] === 'user') {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['show_modal'] = true; 
                $_SESSION['user_role'] = $row['role'];
                echo "<script>
                var myModal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
                        myModal.show();
                </script>";
                echo '<script>
                        setTimeout(function(){
                            window.location.href = "../index.php";
                        }, 1000);
                      </script>';
            }
        } else {
            echo "<script>alert('Wrong password, please try again.')</script>";
        }
    } else {
        echo "<script>alert('No account found with this email or username.')</script>";
    }

    $stmt->close();
    $conn->close();
}

?>


    
  <script src="../bootstrap.bundle.min.js"></script>
  <script>
      function toggleForms() {
        document.getElementById('chk').checked = !document.getElementById('chk').checked;
}
document.getElementById('agreeButton').addEventListener('click', function() {
    document.getElementById('terms').checked = true;
    // Close the modal
    var termsModal = bootstrap.Modal.getInstance(document.getElementById('termsModal'));
    termsModal.hide();
});
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.querySelector('input[name="password"]').value;
    if (password.length < 8) {
      alert('Password must be at least 8 characters long.');
      e.preventDefault();
    }
  });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 <script src="./bootstrap.bundle.min.js"></script>
</body>
</html>
