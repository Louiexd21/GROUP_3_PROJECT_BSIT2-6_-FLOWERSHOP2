<?php
include './db_connection.php';
include './common_function.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Shop</title>
    <link rel = "stylesheet" href = "styles.css">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- bootstrap css -->
    <link rel = "stylesheet" href = "bootstrap.min.css">
    <style>
   

   .card {
        margin-bottom: -20px; 
        border: none; 
        border-radius: 30px; 
        box-shadow: 2px 10px 8px 8px rgba(0, 0, 0, 0.3); 
        transition: transform 0.2s ease, box-shadow 0.2s ease; 
        margin-top: 50px;
        font-family: Poppins;
        }

    .card img{
        object-fit: cover;
        height: 20rem;
    }
   
    body{
    background-color: lightpink;
    }

    .card .card-title{
    font-weight: 650;
    font-size: 30px;
    color: black;
    padding: 0 3px;
    text-align: center;
    }

    .card .card-text{
        font-weight: 900;
        font-size: 15px;
        color: black;
        padding: 0 -50px;
        text-align: center;
    }
    .card:hover { 
        transform: scale(1.05);
        transition: transform 0.2s;
    }
    .card-img-top {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px; 
    }

    .btn-primary {
        border-radius: 50px;
        padding: 10px 20px; 
        background-color: rgba(255, 0, 0, 0.3);
        border-color: pink; 
    }

    .btn-primary:hover{
        cursor: pointer;
        /* background-color: pink; */
        /* background: linear-gradient(to left, cyan, pink); */
    }


    /* .pheading{
        text-align: center;
        margin-top: 40px;
        font-size: 50;
        font-variant: small-caps;

    } */

    .category-heading {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 20px 0;
    }

    .pheading {
    margin-top: 40px;
    font-size: 30px; 
    text-align: center;
    }   

    .line {
    flex: 1;
    height: 1px;
    background-color: #000;
    margin: 10px;
    margin-top: 38px;
    }

    .hidden {
            display: none;
        }

    .dropdown a{
            margin-top: 1px;
            border-radius: 20px;
        }
        .dropdown:hover .dropdown-menu{
    display: block;
}
     .dropdown li{
        padding: 2px;
     }
     .dropdown li a{
        display: block;
     }
     .dropdown li a:hover{
        background-color: #e5345b;
     }
    .dropdown a:hover{
        cursor: pointer;
        color: #fff;
    }
    .grayscale {
        filter: grayscale(100%) brightness(50%);
}


    /* media queries */
@media(min-width: 992px){
    .nav-item{
        border-bottom: none;
    }
}
   
  
    </style>
</head>
<body>
    
    <!-- navbar -->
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
                <img src = "Cart_page/logo1.png" alt = "site icon">
            </a>
            <form  action="search_product.php" class="d-flex mt-2 order-lg-2">
                    <input type="search" class="form-control me-2" placeholder="Search" arial-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
            <div class = "order-lg-2 nav-btns">
                <a href="./Cart_page/cart.php">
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
                        <a class = "nav-link text-uppercase text-dark" href = "./index.php#header">home</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "./index.php#collection">collection</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "./index.php#special">specials</a>
                    </li>
                    <li class = "nav-item px-2 py-2 border-0">
                        <a class = "nav-link text-uppercase text-dark" href = "./index.php#popular">popular</a>
                    </li>                   
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "./index.php#about">about us</a>
                    </li>
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = " ./project/index.php">Products</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <?php 
            search_product();
            ?>
        </div>
    </div>
    <!-- header -->
</body>
</html>
   