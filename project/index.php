<?php
include '../db_connection.php';
include '../common_function.php';
cart();

error_reporting(E_ALL);
ini_set('display_errors', 1);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="products.css">
    
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- bootstrap css -->
    <link rel = "stylesheet" href = "../bootstrap.min.css">
    <title>Shop</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        body{
    font-family: var(--sm-font);
}

/* button */
.bg-primary{
    background-color: var(--pink)!important;
}

.btn:not(.nav-btns button){
    background-color: #fff;
    color: rgb(85, 85, 85);
    padding: 10px 28px;
    border-radius: 25px;
    border: 1px solid rgb(85, 85, 85);
}
.btn:not(.nav-btns button):hover{
    background-color: var(--pink);
    color: #fff;
    border-color: var(--pink);
}
.btn i{
  font-size: 25px;
}

/* text color */
.text-primary{
    color: var(--pink)!important;
}

/* navbar */
.navbar{
    -webkit-box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
            box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
    background: linear-gradient( 90deg, cyan, pink);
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
.fa:hover{
    color: var(--pink);
}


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
    <!-- Add to Cart Success Modal with Check Animation -->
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
            <a class = "navbar-brand d-flex justify-content-between align-items-center order-lg-0" href = "../index.php">
                <img src = "../Cart_page/logo1.png" alt = "site icon">
            </a>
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
            <form  action="../search_product.php" class="d-flex mt-2 order-lg-2">
                    <input type="search" class="form-control me-2" placeholder="Search" arial-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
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

                <!-- Dropdown Filter inside Navbar -->
            <div class="dropdown show mt-2">
            <a class="nav-link dropdown-toggle text-uppercase text-dark" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Products</a>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                    <?php getcategories(); ?>
                </ul>
            </ul>
        </div>
                        </div>
                      </div>
                </ul>
            </div>
        </div>
    </nav>
    
 </div>
 <div class="container mt-5 pb-5" style="padding-top: 90px;">
 <?php 
 // Start the session to access session variables

$selected_category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;

$select_query = "
    SELECT 
        p.product_id, p.product_title, p.product_description, 
        p.product_keywords, p.category_id, p.product_image, 
        p.product_price, p.stock, c.category_title 
    FROM product p 
    INNER JOIN categories c 
    ON p.category_id = c.category_id 
";

if ($selected_category_id) {
    $select_query .= " WHERE p.category_id = $selected_category_id ";
}

$select_query .= " ORDER BY c.category_title, p.product_title";

$result_query = mysqli_query($conn, $select_query);

$current_category = null;

while($row = mysqli_fetch_assoc($result_query)){
    $product_id = $row['product_id'];
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_keywords = $row['product_keywords'];
    $product_category = $row['category_id'];
    $product_image = $row['product_image'];
    $product_price = $row['product_price'];
    $category_title = $row['category_title'];
    $product_stocks = $row['stock'];

    // Display the category title if it's a new category
    if ($current_category != $product_category) {
        if ($current_category !== null) {
            echo "</div>"; 
        }
        echo "<div class='category-heading'>";
        echo "<span class='line'></span>"; 
        echo "<h1 class='pheading'>$category_title</h1>";
        echo "<span class='line'></span>"; 
        echo "</div>";
        echo "<div class='row justify-content-center'>";
        $current_category = $product_category;
    }

    $grayscale_class = ($product_stocks <= 0) ? 'grayscale' : '';

    echo "
    <div class='col-sm-6 col-md-4 col-lg-3 product-card' data-category='$product_category'>
        <div class='card d-flex justify-content-center'>
            <img src='../admin/product_images/$product_image' class='card-img-top' alt='Product Image'>
            <div class='card-body text-center'>
                <h5 class='card-title'>$product_title</h5>
                <p class='card-text'>$product_description</p>
                <div class='d-flex justify-content-between align-items-center'>
                    <p class='card-text'><strong>₱$product_price</strong></p>
                    <p>Stocks: $product_stocks</p>";

                    if ($product_stocks > 0) {
                        if (isset($_SESSION['user_id'])) {
                            // User is logged in, normal add to cart link
                            echo "<a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to Cart</a>";
                        } else {
                            // User is not logged in
                            $_SESSION['pending_cart'] = $product_id; // Store the specific product ID
                    
                            // Redirect to login page with a return URL
                            echo "<a href='../login/index.php?redirect=cart' class='btn btn-primary'>Add to Cart</a>";
                        }
                    } else {
                        echo "<button class='btn btn-secondary' disabled>Out of Stock</button>";
                    }
    echo "      </div>
            </div>
        </div>
    </div>";
}

echo "</div>"; // Close the last category row
?>

</div> 
<div class="container mt-5">
        <div class="row justify-content-center">
            <?php 
            search_product();
            ?>
        </div>
    </div>
        <!-- Products -->
    <footer class = "bg-dark py-5 pt-5">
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
    
            <!-- end -->
<script src="../bootstrap.bundle.js"></script>
  <!-- jquery -->
  <script src = "js/jquery-3.6.0.js"></script>
  <!-- isotope js -->
  <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.js"></script>
  <!-- bootstrap js -->
  <script src = "bootstrap.min.js"></script>
  <script src = "js/script.js"></script>

<script>
 document.querySelectorAll('.filter-btn').forEach(button => {
    button.addEventListener('click', function(event) {
        event.preventDefault();  // Prevent the default link behavior

        // Get the selected category from the data-category attribute and convert to lowercase
        const category = this.getAttribute('data-category').toLowerCase();

        // Loop through all product cards
        document.querySelectorAll('.col-sm-6').forEach(card => {
            // Get the product's category and convert to lowercase for comparison
            const cardCategory = card.getAttribute('data-category').toLowerCase();

            // If 'all' is selected, show all products, otherwise filter by category
            if (category === 'all') {
                card.classList.remove('hidden');
            } else {
                if (cardCategory === category) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            }
        });
    });
});
</script>
</body>
</html>
