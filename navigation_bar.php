<?php include 'db_connection.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href = "styles.css">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- bootstrap css -->
    <link rel = "stylesheet" href = "bootstrap.min.css">
    <style>
          .search-form {
            display: none; /* Initially hide the form on small screens */
        }
        @media (min-width: 992px) {
            .search-form {
                display: flex !important; /* Show form on larger screens */
            }
            .search-icon {
                display: none !important; /* Hide icon on larger screens */
            }
        }
    </style>
</head>
<body>
        
<nav class = "navbar navbar-expand-lg navbar-light bg-white py-2 fixed-top">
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
                <a href='./login/index.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome Guest</a>
            ";
            }else{
                echo "
                <a href='./user_area/user_dashboard1.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome ". htmlspecialchars($user['username']) ."</a>
            ";
            } 
            ?>
        <div class = "container-fluid">
            <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "#header">
                <img src = "../Cart_page/logo1.png" alt = "site icon">
            </a>
            <div class = "order-lg-2 nav-btns">
                <a href="./Cart_page/cart.php">
                    <button type = "button" class = "btn position-relative">
                        <i class = "fa fa-shopping-cart"></i>
                        <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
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
                <form  action="search_product.php" class="d-flex mt-2 order-lg-2">
                    <input type="search" class="form-control me-2" placeholder="Search" arial-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
                <button class="btn btn-outline-light search-icon d-lg-none" id="searchIcon" aria-label="Search">
                    <i class="fas fa-search"></i> <!-- Font Awesome icon -->
                </button>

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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- jquery -->
    <script src = "./js/jquery-3.6.0.js"></script>
    <!-- isotope js -->
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.js"></script>
    <!-- bootstrap js -->
    <script src = "bootstrap.min.js"></script>
    <script src = "./js/script.js"></script>
</body>
</html>