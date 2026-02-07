<?php include '../db_connection.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dynamic Team Section</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../bootstrap.min.css">
  <link rel="stylesheet" href="aboutus.css">
  <style>
   
  </style>
</head>
<body>
<nav class = "navbar navbar-expand-lg navbar-light bg-white py-2 fixed-top ">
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
                <a href='./login/index.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome Guest</a>
            ";
            }else{
                echo "
                <a href='./user_area/user_dashboard1.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome ". htmlspecialchars($user['username']) ."</a>
            ";
            } 
            ?>
            <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "../index.php">
                <img src = "../Cart_page/logo1.png" alt = "site icon">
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
<section class="team-section mt-5">
  <div class="container">
    <h2 class="text-center">Our Creative Minds</h2>
    <div class="row justify-content-center">
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img src="kath.jpg" class="img-fluids" alt="Katrina Mae Apostol">
          <div class="team-member-info">
            <h4>Katrina Mae Apostol</h4>
            <div class="position">Florist</div>
            <p>Designs and arranges floral arrangements for various occasions, including weddings, funerals, and special events.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img src="ghel.jpg" alt="Angel Lazarte">
          <div class="team-member-info">
            <h4>Angel Lazarte</h4>
            <div class="position">Shop Manager</div>
            <p>Oversees daily operations, including staff management, inventory control, and customer service.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img src="louie.jpg" alt="Jan Louie Salimbago">
          <div class="team-member-info">
            <h4>Jan Louie Salimbago</h4>
            <div class="position">Sales Associate</div>
            <p>Assists customers with their purchases, provides information on flower care, and handles transactions.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img src="facundo.jpg" alt="John Paul Facundo">
          <div class="team-member-info">
            <h4>John Paul Facundo</h4>
            <div class="position">Floral Designer Assistant</div>
            <p>Supports the main florist by preparing flowers, arranging bouquets, and performing general maintenance tasks.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img src="andrie.jpg" alt="Andrei Montecillo">
          <div class="team-member-info">
            <h4>Andrei Montecillo</h4>
            <div class="position">Delivery Driver</div>
            <p>Transports flower arrangements from the shop to customers while ensuring timely and safe delivery.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img src="eugene.jpg" alt="Eugene Deguinio">
          <div class="team-member-info">
            <h4>Eugene Deguinio</h4>
            <div class="position">Inventory Coordinator</div>
            <p>Manages flower and supply inventory, orders new stock, and ensures the shop is well-supplied with fresh flowers.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="../bootstrap.bundle.js"></script>
</body>
</html>