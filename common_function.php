<?php 
session_start();
// Search
function search_product(){
    global $conn;
    if(isset($_GET['search_data_product'])){
        $search_data_value = $_GET['search_data'];
    $search_query = "SELECT * FROM product WHERE product_keywords like '%$search_data_value%'";
            $result_query = mysqli_query($conn, $search_query);
            // $row = mysqli_fetch_assoc($result_query);
            while($row=mysqli_fetch_assoc($result_query)){
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_keywords = $row['product_keywords'];
                $product_category = $row['category_id'];
                $product_image = $row['product_image'];
                $product_price = $row['product_price'];
            echo
            "<div class='col-md-4 mt-5' style='margin-top: top 50px;'>
                <div class='card shadow'>
                    <img src='./admin/product_images/$product_image' class='card-img-top' alt='Product Image' >
                    <div class='card-body text-center'>
                        <h5 class='card-title'>$product_title</h5>
                        <p class='card-text'>$product_description </p>
                        <div class='d-flex justify-content-between align-items-center'>
                        <p class='card-text'><strong>₱$product_price</strong></p>";
                         // Check if the user is logged in
                                if (isset($_SESSION['user_id'])) {
                                    // User is logged in, allow them to add to cart
                                    echo "<a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to Cart</a>";
                                } else {
                                    // User is not logged in, redirect them to the login page
                                    // echo "<script>alert('You must log in before add to cart')</script>";
                                    echo "<a href='#' class='btn btn-primary' onclick='redirectWithDelay()'>Add to Cart</a>";

                                }
                        echo "
                        </div>
                    </div>
                </div>
            </div>";
        }
    }else{
        // echo "<script>alert('Please Enter a keyword')</script>";
    }
}
function getcategories(){
    global $conn;
    echo "<li><a class='dropdown-item' href='./index.php'>All Products</a></li>";
    $select_categories = "SELECT * FROM categories";
    $result_categories = mysqli_query($conn, $select_categories);

    if (!$result_categories) {
        die('Query failed: ' . mysqli_error($conn));
    }

    while($row_data = mysqli_fetch_assoc($result_categories)){
        $category_title = htmlspecialchars($row_data['category_title'], ENT_QUOTES, 'UTF-8');
        $category_id = $row_data['category_id'];
        echo "<li><a class='dropdown-item' href='./index.php?category_id=$category_id'>$category_title</a></li>";
    }
}

function display_category_products() {
    global $conn;

    if (isset($_GET['category'])) {
        $category_id = $_GET['category'];

        // Use prepared statements to prevent SQL injection
        $select_query = "SELECT * FROM product WHERE category_id = ?";
        $stmt = mysqli_prepare($conn, $select_query);
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        mysqli_stmt_execute($stmt);
        $result_query = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_keywords = $row['product_keywords'];
            $product_category = $row['category_id'];
            $product_image = $row['product_image'];
            $product_price = $row['product_price'];

            echo "
            <div class='col-sm-6 col-md-4 col-lg-3'>
                <div class='card d-flex justify-content-center'>
                    <img src='../admin/product_images/$product_image' class='card-img-top' alt='$product_title'>
                    <div class='card-body text-center'>
                        <h5 class='card-title'>$product_title</h5>
                        <p class='card-text'>$product_description</p>
                        <div class='d-flex justify-content-between align-items-center'>
                            <p class='card-text'><strong>₱$product_price</strong></p>";
                            
                            // Check if the user is logged in
                            if (isset($_SESSION['user_id'])) {
                                // User is logged in, allow them to add to cart
                                echo "<a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to Cart</a>";
                            } else {
                                // User is not logged in, redirect them to the login page
                                echo "<script>alert('You must log in before add to cart')</script>";
                                echo "<a href='#' class='btn btn-primary' onclick='redirectWithDelay()'>Add to Cart</a>";
                        }
            echo "      </div>
                    </div>
                </div>
            </div>";
        }
        mysqli_stmt_close($stmt);
    }
}

function cart() {
    include('db_connection.php'); 

    if (isset($_GET['add_to_cart'])) {
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $product_id = $_GET['add_to_cart'];


            $product_query = "SELECT * FROM product WHERE product_id = '$product_id'";
            $product_result = mysqli_query($conn, $product_query);
            $product = mysqli_fetch_assoc($product_result);

            $product_title = $product['product_title'];
            $product_price = $product['product_price'];
            $product_description = $product['product_description'];
            $product_image = $product['product_image'];

            // Check if the product is already in the cart
            $check_cart_query = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
            $check_result = mysqli_query($conn, $check_cart_query);

            if (mysqli_num_rows($check_result) > 0) {
                // If the product is already in the cart, increase the quantity
                $update_cart_query = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
                mysqli_query($conn, $update_cart_query);
            } else {
                // Otherwise, insert the product into the cart with details
                $insert_cart_query = "INSERT INTO cart (user_id, product_id, product_title, product_description, product_price, product_image, quantity) VALUES ('$user_id', '$product_id', '$product_title', '$product_description', '$product_price', '$product_image', 1)";
                mysqli_query($conn, $insert_cart_query);
            }

            // Get the updated cart count
            $cart_count_query = "SELECT SUM(quantity) as total_quantity FROM cart WHERE user_id = '$user_id'";
            $cart_count_result = mysqli_query($conn, $cart_count_query);
            $cart_count_row = mysqli_fetch_assoc($cart_count_result);
            $cart_count = $cart_count_row['total_quantity'];

            // Return JSON response with status 'success' and cart count
            echo json_encode(['status' => 'success', 'cart_count' => $cart_count]);

            // Trigger the modal using JavaScript
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    var addToCartModal = new bootstrap.Modal(document.getElementById('addToCartModal'));
                    addToCartModal.show();

                    setTimeout(function() {
                        addToCartModal.hide();
                    }, 3000); // Modal fades away after 3 seconds
                });
            </script>";

        } else {
            // If user is not logged in, return error status
            echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
        }
    } elseif (isset($_GET['get_cart_count'])) {
        // Handle request to get the current cart count
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $cart_count_query = "SELECT SUM(quantity) as total_quantity FROM cart WHERE user_id = '$user_id'";
            $cart_count_result = mysqli_query($conn, $cart_count_query);
            $cart_count_row = mysqli_fetch_assoc($cart_count_result);
            $cart_count = $cart_count_row['total_quantity'];

            // Return cart count
            echo json_encode(['status' => 'success', 'cart_count' => $cart_count]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
        }
    }
}


function getCartCount($user_id) {
    global $conn;
    $query = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] ? $row['count'] : 0;
}
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['user_id'])) {
        $cartCount = getCartCount($_SESSION['user_id']);
    } else {
        echo json_encode(['cartCount' => 0]);
    }
}

    ?>


<script>
function redirectWithDelay() {
    setTimeout(function() {
        window.location.href = './login/index.php';
    }, 1000); // 1000 milliseconds = 1 second
}
</script>
