<?php
include './db_connection.php';
include './common_function.php';

if (isset($_SESSION['user_id']) && isset($_SESSION['show_modal'])) {
    echo '
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var welcomeModal = new bootstrap.Modal(document.getElementById("welcomeModal"));
        welcomeModal.show();

        setTimeout(function() {
            welcomeModal.hide();
        }, 5000); // 5000 milliseconds = 5 seconds
    });
    </script>
    ';
    // Unset the session variable so the modal doesn't show again on refresh
    unset($_SESSION['show_modal']);
}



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
     <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel = "stylesheet" href = "bootstrap.min.css">
</head>
<body>
    <!-- Auto Show Modal -->
     <div class="modal fade" id="welcomeModal" tabindex="-1" aria-labelledby="welcomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #FADADD; border: none; border-radius: 10px;">
            <div class="modal-header" style="border-bottom: none;">
            <h5 class="modal-title" id="welcomeModalLabel" style="color: #D88383;">Welcome Back!</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: #F4A8A8;"></button>
      </div>
      <div class="modal-body">
        <p style="color: #D88383;">Login Successfully!</p>
      </div>
    </div>
  </div>
</div>
<!-- Add to cart modal -->
<div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header justify-content-center border-0">
            <div class="success-checkmark">
                <div class="check-icon">
                    <span class="icon-line line-tip"></span>
                    <span class="icon-line line-long"></span>
                    <div class="icon-circle"></div>
                    <div class="icon-fix"></div>
                </div>
            </div>
            </div>
            <div class="modal-body">
                <h5 class="modal-title" id="addToCartModalLabel">Item Added to Cart</h5>
                <p>The item has been successfully added to your cart!</p>
            </div>
        </div>
    </div>
</div>


<?php 
cart();
?>
    <!-- navbar -->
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
                <a href='./login/index.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome Guest</a>
            ";
            }else{
                echo "
                <a href='./user_area/user_dashboard1.php' class='nav-link text-dark order-lg-3 mb-5'>Welcome ". htmlspecialchars($user['username']) ."</a>
            ";
            } 
            ?>
            <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "#header">
                <img src = "Cart_page/logo1.png" alt = "site icon">
            </a>
            <div class = "order-lg-2 nav-btns">
                <a href="./Cart_page/cart.php">
                    <button type = "button" class = "btn position-relative">
                        <i class = "fa fa-shopping-cart"></i>
                        <?php
                        if (isset($_SESSION['user_id'] )) {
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
                <a href="#testimonials">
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

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse text-center" id="navbarNav">
                 <form  action="search_product.php" class="d-flex mt-2 order-lg-2">
                    <input type="search" class="form-control me-2" placeholder="Search" arial-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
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
                    <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "./project/index.php">Products</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div>
    </div>
    
    
    <!-- header -->
    <header id = "header" class = "vh-100 carousel slide" data-bs-ride = "carousel" style = "padding-top: 104px;">
        <div class = "container h-100 d-flex align-items-center carousel-inner">
            <div class = "text-center carousel-item active">
                <h2 class = "text-capitalize text-white">best arrangements</h2>
                <h1 class = "text-uppercase py-2 fw-bold text-white">special bouquets</h1>
                <a href = "./project/index.php" class = "btn mt-3 text-uppercase">shop now</a>
            </div>
            <div class = "text-center carousel-item">
                <h2 class = "text-capitalize text-white">best price & offer</h2>
                <h1 class = "text-uppercase py-2 fw-bold text-white">fresh new flowers</h1>
                <a href = "./project/index.php" class = "btn mt-3 text-uppercase">buy now</a>
            </div>
        </div>

        <button class = "carousel-control-prev" type = "button" data-bs-target="#header" data-bs-slide = "prev">
            <span class = "carousel-control-prev-icon"></span>
        </button>
        <button class = "carousel-control-next" type = "button" data-bs-target="#header" data-bs-slide = "next">
            <span class = "carousel-control-next-icon"></span>
        </button>
    </header>
    <!-- collection -->
    <section id = "collection" class = "py-5 fade-in">
        <div class = "container">
            <div class = "title text-center">
                <h2 class = "position-relative d-inline-block">Our Collection</h2>
            </div>

            <div class = "row g-0">
                <div class = "d-flex flex-wrap justify-content-center mt-5 filter-button-group">
                    <button type = "button" class = "btn m-2 text-dark active-filter-btn" data-filter = "*">All</button>
                    <button type = "button" class = "btn m-2 text-dark" data-filter = ".best">Best Sellers</button>
                    <button type = "button" class = "btn m-2 text-dark" data-filter = ".season">Seasonal Flowers</button>
                    <button type = "button" class = "btn m-2 text-dark" data-filter = ".gift">Gifts</button>
                </div>

                <div class = "collection-list mt-4 row gx-0 gy-3">
                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 best">
                        <div class = "collection-img position-relative">
                            <img src = "images/rose.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">roses</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 season">
                        <div class = "collection-img position-relative">
                            <img src = "images/lotuss.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">lotus</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 gift">
                        <div class = "collection-img position-relative">
                            <img src = "images/bear.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">teddy bear</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 best">
                        <div class = "collection-img position-relative">
                            <img src = "images/tulip.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">tulips</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 season">
                        <div class = "collection-img position-relative">
                            <img src = "images/hibiscuss.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">hibiscus</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 gift">
                        <div class = "collection-img position-relative">
                            <img src = "images/gift.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">gift basket</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 best">
                        <div class = "collection-img position-relative">
                            <img src = "images/lily.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">lilies</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>

                    <div class = "col-md-6 col-lg-4 col-xl-3 p-2 season">
                        <div class = "collection-img position-relative">
                            <img src = "images/jasmines.png" class = "w-100">
                            <span class = "position-absolute bg-primary text-white d-flex align-items-center justify-content-center">sale</span>
                        </div>
                        <div class = "text-center">
                            <div class = "rating mt-3">
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                                <span class = "text-primary"><i class = "fas fa-star"></i></span>
                            </div>
                            <p class = "text-capitalize my-1">jasmine</p>
                            <span class = "fw-bold">₱ 45.50</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- special products -->
    <section id = "special" class = "py-5 fade-in">
        <div class = "container">
            <div class = "title text-center py-5">
                <h2 class = "position-relative d-inline-block">Special Selection</h2>
            </div>

            <div class = "special-list row g-0">
                <?php   
            $select_query = "SELECT * FROM product ORDER BY rand() limit 4";
            $result_query = mysqli_query($conn, $select_query);
            // $row = mysqli_fetch_assoc($result_query);
            while($row=mysqli_fetch_assoc($result_query)){
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_keywords = $row['product_keywords'];
                $product_category = $row['category_id'];
                $product_image = $row['product_image'];
                $product_price = $row['product_price'];
                $product_stocks = $row['stock'];
                

                echo "
                <div class = 'col-md-6 col-lg-4 col-xl-3 p-2'>
                    <div class = 'special-img position-relative overflow-hidden'>
                        <img src = './admin/product_images/$product_image' class = 'w-100'>
                        <span class = 'position-absolute d-flex align-items-center justify-content-center text-primary fs-4'>
                            <i class = 'fas fa-heart'></i>
                        </span>
                    </div>
                    <div class = 'text-center'>
                        <p class = 'text-capitalize mt-3 mb-1'>$product_title</p>
                        <span class = 'fw-bold d-block'>₱ $product_price</span>";
                        if ($product_stocks > 0) {
                            if (isset($_SESSION['user_id'])) {
                                // User is logged in, normal add to cart link
                                echo "<a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to Cart</a>";
                            } else {
                                // User is not logged in
                                $_SESSION['pending_cart'] = $product_id; // Store the specific product ID
                        
                                // Redirect to login page with a return URL
                                echo "<a href='./login/index.php?redirect=cart' class='btn btn-primary'>Add to Cart</a>";
                            }
                        } else {
                            echo "<button class='btn btn-secondary' disabled>Out of Stock</button>";
                        }
            echo "
                    </div>
                </div>";
            }
?>
    </section>
   
    <!-- offers -->
    <section id = "offers" class = "py-5 fade-in">
        <div class = "container">
            <div class = "row d-flex align-items-center justify-content-center text-center justify-content-lg-start text-lg-start">
                <div class = "offers-content">
                    <span class = "text-white">Discount Up To 40%</span>
                    <h2 class = "mt-2 mb-4 text-white">Grand Sale Offer!</h2>
                    <a href = "./project/index.php" class = "btn">Buy Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- popular -->
    <section id = "popular" class = "py-5 fade-in">
        <div class = "container">
            <div class = "title text-center pt-3 pb-5">
                <h2 class = "position-relative d-inline-block ms-4">Our Most Loved Arrangements</h2>
            </div>

            <div class = "row">
                <div class = "col-md-6 col-lg-4 row g-3">
                    <h3 class = "fs-5">Top Rated</h3>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/sun.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Sunflowers</p>
                            <span>₱ 3000.00</span>
                        </div>
                    </div>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/peonies.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Peonies</p>
                            <span>₱ 1000.00</span>
                        </div>
                    </div>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/daisy.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Daisies</p>
                            <span>₱ 1,500.00</span>
                        </div>
                    </div>
                </div>

                <div class = "col-md-6 col-lg-4 row g-3">
                    <h3 class = "fs-5">Best Selling</h3>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/red.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Romantic Red Rose Bouquet</p>
                            <span>₱ 4000.00</span>
                        </div>
                    </div>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/carnation.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Carnation Classic</p>
                            <span>₱ 3000.00</span>
                        </div>
                    </div>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/tulips.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Spring Tulip Bouquet</p>
                            <span>₱ 1000.00</span>
                        </div>
                    </div>
                </div>

                <div class = "col-md-6 col-lg-4 row g-3">
                    <h3 class = "fs-5">On Sale</h3>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/yellow.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Sunshine on Sale Bouquet</p>
                            <span>₱ 400.00</span>
                        </div>
                    </div>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/mix.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Mixed Seasonal Bouquets</p>
                            <span>₱ 700.00</span>
                        </div>
                    </div>
                    <div class = "d-flex align-items-start justify-content-start">
                        <img src = "images/budget.png" alt = "" class = "img-fluid pe-3 w-25">
                        <div>
                            <p class = "mb-0">Budget-Friendly Romantic Bouquet</p>
                            <span>₱ 500.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- about us -->
    <section id = "about" class = "py-5 fade-in">
        <div class = "container">
            <div class = "row gy-lg-5 align-items-center">
                <div class = "col-lg-6 order-lg-1 text-center text-lg-start">
                    <div class = "title pt-3 pb-5">
                        <h2 class = "position-relative d-inline-block ms-4">About Us</h2>
                    </div>
                    <p class = "lead text-muted">Welcome to bloom flowerShop!</p>
                    <p>We are passionate about flowers and dedicated to bringing you beautiful, fresh arrangements for any occasion.
                         Our team carefully selects each bloom to ensure the highest quality and designs every bouquet with care.Whether you're celebrating a special moment or just want to brighten someone's day, we're here to help with flowers that speak from the heart.
                        
                        </p>
                        <a href="about_us/aboutus.php"><button class="btn">See more</button></a>
                </div>
                <div class = "col-lg-6 order-lg-0">
                    <img src = "images/about-us.jpg" alt = "" class = "img-fluid">
                </div>
            </div>
        </div>
    </section>
            
     
     
    <section id="testimonials" class="fade-in">
    <div class="testimonial-heading">
        <div class="title pt-3 pb-5">
            <h2 class="position-relative d-inline-block ms-4">Reviews</h2>
        </div>
    </div>
    <div class="testimonial-slider">
        <?php
        // Fetch the feedback from the database
        $query_get_feedback = "SELECT f.*, u.username,u.fname, u.lname, u.user_id , u.user_image
                               FROM feedback f 
                               JOIN user_table u ON f.user_id = u.user_id 
                               ORDER BY f.feedback_date DESC";
        $result_get_feedback = mysqli_query($conn, $query_get_feedback);

        if (mysqli_num_rows($result_get_feedback) > 0) {
            while ($feedback = mysqli_fetch_assoc($result_get_feedback)) {
                $username = $feedback['username'];
                $fname = $feedback['fname'];
                $lname = $feedback['lname'];
                $rating = $feedback['rating'];
                $description = $feedback['description'];
                $feedback_date = $feedback['feedback_date'];
                $user_id = $feedback['user_id'];
                $profile_image = $feedback['user_image'];
                echo '
                <div class="testimonial-box">
                    <div class="box-top">
                        <div class="profile">
                            <div class="profile-img">';
                            echo  '<img src="./login/user_images/'. $profile_image . '"alt="' . $username . '\'s Profile Image"/>';
                           echo '</div>
                            <div class="name-user">
                                <strong>' . $fname. ' '. $lname . '</strong>
                                <span>@' . $username . '</span>
                            </div>
                        </div>
                        <div class="reviews">';

                // Display star ratings
                for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $rating) {
                        echo '<i class="fas fa-star"></i>';
                    } else {
                        echo '<i class="far fa-star"></i>';
                    }
                }

                echo '    </div>
                    </div>
                    <div class="client-comment">
                        <p>' . $description . '</p>
                    </div>
                </div>';
            }
        } else {
            echo '<p>No reviews available.</p>';
        }
        ?>
    
</section>
    <!-- footer -->
    
    <!-- footer -->
    <footer class = "bg-dark py-5">
        <div class = "container">
            <div class = "row text-white g-4">
                <div class = "col-md-6 col-lg-3">
                    <a class = "text-uppercase text-decoration-none brand text-white" href = "index.html">Bloom</a>
                    <p class = "text-white text-muted mt-3">We are more than just a flower shop. We are a community of flower lovers who believe in the magic of blooms. When you choose BlossomFlowerShop, you’re not just buying flowers; you’re sharing in our passion for beauty and joy.</p>
                </div>

                <div class = "col-md-6 col-lg-3">
                    <h5 class = "fw-light">Links</h5>
                    <ul class = "list-unstyled">
                        <li class = "my-3">
                            <a href = "#" class = "text-white text-decoration-none text-muted">
                                <i class = "fas fa-chevron-right me-1"></i> Home
                            </a>
                        </li>
                        <li class = "my-3">
                            <a href = "#collection" class = "text-white text-decoration-none text-muted">
                                <i class = "fas fa-chevron-right me-1"></i> Collection
                            </a>
                        </li>
                        <li class = "my-3">
                            <a href = "#about" class = "text-white text-decoration-none text-muted">
                                <i class = "fas fa-chevron-right me-1"></i> About Us
                            </a>
                        </li>
                    </ul>
                </div>

                <div class = "col-md-6 col-lg-3">
                    <h5 class = "fw-light mb-3">Contact Us</h5>
                    <div class = "d-flex justify-content-start align-items-start my-2 text-muted">
                        <span class = "me-3">
                            <i class = "fas fa-map-marked-alt"></i>
                        </span>
                        <span class = "fw-light">
                            Trece Martires City, Cavite
                        </span>
                    </div>
                    <div class = "d-flex justify-content-start align-items-start my-2 text-muted">
                        <span class = "me-3">
                            <i class = "fas fa-envelope"></i>
                        </span>
                        <span class = "fw-light">
                          <a href="mailto:BloomFlowers@gmail.com?subject=Inquiry&body=Hello, I would like to inquire about...">
                            bloom.support@gmail.com</a>
                        </span>
                    </div>
                    <div class = "d-flex justify-content-start align-items-start my-2 text-muted">
                        <span class = "me-3">
                            <i class = "fas fa-phone-alt"></i>
                        </span>
                        <span class = "fw-light">
                            +9786 6776 236
                        </span>
                    </div>
                </div>

                <div class = "col-md-6 col-lg-3">
                    <h5 class = "fw-light mb-3">Follow Us</h5>
                    <div>
                        <ul class = "list-unstyled d-flex">
                            <li>
                                <a href = "https://www.facebook.com/blooms.flowershop?mibextid=ZbWKwL" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href = "https://x.com/bloomsflower2?t=VaBOPQMJRGmWjA3EdJn9jQ&s=09" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href = "https://www.instagram.com/bloomflowershop2024?igsh=aXFzZ3VhY3ExeWR2" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href = "https://pin.it/4JPHUa00X" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-pinterest"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src = "./js/script.js"></script>
<script src="./js/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="./bootstrap.bundle.js"></script>
    <!-- jquery -->
    <script src = "./js/jquery-3.6.0.js"></script>  
    <!-- isotope js -->
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.js"></script>
    <!-- bootstrap js -->
    <script src = "bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
   $(document).ready(function() {
    // On page load, fetch the current cart count
    $.ajax({
        url: 'common_function.php',
        method: 'GET',
        data: { get_cart_count: true },
        success: function(response) {
            var data = JSON.parse(response);
            if (data.status === 'success') {
                $('#cart-count').text(data.cart_count);
            }
        }
    });

    // Adding product to the cart
    $('.add-to-cart-btn').click(function() {
        var productId = $(this).data('product-id');

        $.ajax({
            url: 'common_function.php',
            method: 'GET',
            data: { add_to_cart: productId },
            success: function(response) {
                var data = JSON.parse(response);
                if (data.status === 'success') {
                    // Update cart count badge
                    $('#cart-count').text(data.cart_count);
                    alert('Add To Cart Successful!');
                } else {
                    alert('Error: ' + data.message);
                }
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const fadeInElements = document.querySelectorAll('.fade-in');

    const options = {
        threshold: 0.3
    };

    const observer = new IntersectionObserver(function (entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }
        });
    }, options);

    fadeInElements.forEach(element => {
        observer.observe(element);
    });
});
$(document).ready(function(){
        $('.testimonial-slider').slick({
            slidesToShow: 2,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            dots: true,
            arrows: false,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    });
    
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
</body> 
</html>
<?php 
error_reporting(E_ALL); // Report all types of errors
ini_set('display_errors', '1'); // Display errors on the screen
?>