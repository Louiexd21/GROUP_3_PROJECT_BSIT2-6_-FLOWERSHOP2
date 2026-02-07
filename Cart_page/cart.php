<?php 
include '../db_connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Transfer session cart items to database cart on login
if (isset($_SESSION['pending_cart'])) {
    $product_id = $_SESSION['pending_cart'];
    
    // Fetch product details
    $product_query = "SELECT product_title, product_description, product_price, product_image FROM product WHERE product_id = '$product_id'";
    $product_result = mysqli_query($conn, $product_query);
    $product_row = mysqli_fetch_assoc($product_result);

    $product_title = $product_row['product_title'];
    $product_description = $product_row['product_description'];
    $product_price = $product_row['product_price'];
    $product_image = $product_row['product_image'];

    // Check if the product is already in the user's cart
    $check_query = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // If product exists, increment the quantity
        $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'";
        mysqli_query($conn, $update_query);
    } else {
        // If product does not exist, insert into cart
        $insert_query = "INSERT INTO cart (user_id, product_id, product_title, product_description, product_price, product_image, quantity) VALUES ('$user_id', '$product_id', '$product_title', '$product_description', '$product_price', '$product_image', 1)";
        mysqli_query($conn, $insert_query);
    }

    // Clear the pending cart session after transferring
    unset($_SESSION['pending_cart']);
}


// Handle quantity update
if (isset($_POST['update_quantity']) || isset($_POST['quantity_input'])) {
    $product_id = $_POST['product_id'];

    // If increment or decrement button is clicked
    if (isset($_POST['update_quantity'])) {
        $action = $_POST['update_quantity']; // 'increment' or 'decrement'

        // Fetch the current quantity from the database
        $query = "SELECT quantity FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $current_quantity = $row['quantity'];

        if ($action == 'increment') {
            $new_quantity = $current_quantity + 1;
        } elseif ($action == 'decrement' && $current_quantity > 1) {
            $new_quantity = $current_quantity - 1;
        }
    } else if (isset($_POST['quantity_input'])) {
        // If user directly enters a quantity
        $new_quantity = (int)$_POST['quantity_input'];
        if ($new_quantity < 1) {
            $new_quantity = 1; // Ensure the quantity does not go below 1
        }
    }

    // Update the quantity in the database
    $update_query = "UPDATE cart SET quantity = '$new_quantity' WHERE user_id = '$user_id' AND product_id = '$product_id'";
    mysqli_query($conn, $update_query);
}

// Handle item removal
if (isset($_POST['remove_item'])) {
    $product_id = $_POST['product_id'];
    $delete_query = "DELETE FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    mysqli_query($conn, $delete_query);
}

// Retrieve cart items for the user
$cart_query = "SELECT c.*, p.product_price FROM cart c INNER JOIN product p ON c.product_id = p.product_id WHERE c.user_id = '$user_id'";
$cart_result = mysqli_query($conn, $cart_query);

$total_price = 0;
$cart_items = [];

if (mysqli_num_rows($cart_result) > 0) {
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $row;
        $total_price += $row['product_price'] * $row['quantity'];
    }
    $_SESSION['total_price'] = $total_price;
} else {
    $_SESSION['total_price'] = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="bootstrap.min.css" rel="stylesheet">
    <link href="cart.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" />
    <style>
        /* Chrome, Safari, Edge, Opera */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        /* Hide arrows in Edge, Internet Explorer, etc. */
        input[type=number] {
            appearance: textfield;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white py-2 fixed-top">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <img src="../images/flower-logo.png" alt="site icon">
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item px-2 py-2"><a class="nav-link text-uppercase text-dark" href="../index.php">Home</a></li>
                <li class="nav-item px-2 py-2">
                    <a href="../user_area/user_dashboard1.php">
                      <button type="button" class="btn position-relative">
                          <i class="fa fa-user"></i>
                      </button>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-12">
            <table class="table table-bordered text-center table-custom">
                <tbody id="cart-items">
                    <tr class="name">
                        <th>Product Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Remove</th>
                    </tr>
                    
                    <?php 
                    if (!empty($cart_items)) {
                        foreach ($cart_items as $item) {
                            $product_id = $item['product_id'];
                            $product_image = $item['product_image'];
                            $product_title = $item['product_title'];
                            $product_price = $item['product_price'];
                            $product_description = $item['product_description'];
                            $quantity = $item['quantity'];
                            $item_total = $product_price * $quantity;
                    ?>
                    <tr>
                        <td><img src="../admin/product_images/<?php echo $product_image; ?>" alt="flower" class="img-thumbnail"></td>
                        <td><?php echo $product_title; ?> <br></td>
                        <td>₱<?php echo $product_price; ?></td>
                        <td><?php echo $product_description  ?></td>
                        <td style="width: 150px;">
                            <form class="quantity-form" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                <div class="input-group">
                                    <button type="button" class="btn btn-adjust decrement" data-id="<?php echo $product_id; ?>">-</button>
                                    <input class="qty quantity-input" type="number" name="quantity_input" value="<?php echo $quantity; ?>" min="1" data-id="<?php echo $product_id; ?>">
                                    <button type="button" class="btn btn-adjust increment" data-id="<?php echo $product_id; ?>">+</button>
                                </div>
                            </form>
                        </td>

                        <td class="item-total-price" data-id="<?php echo $product_id; ?>" data-price="<?php echo $product_price; ?>">₱<?php echo number_format($item_total, 2); ?></td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                <button type="submit" name="remove_item" class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='7'>Your cart is empty.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-5">
            <div class="card card-custom">
                <div class="card-body">
                    <h2 class="card-title text-pink">Cart Summary</h2>
                    <p class="summary-item">Total Items: <span id="total-items"><?php echo count($cart_items); ?></span></p>
                    <p class="summary-item">Total Price: ₱<span id="total-price"><?php echo number_format($total_price, 2); ?></span></p>
                    <?php if(count($cart_items) > 0) { ?>
                        <a href="../payment/billing_info.php" class="btn btn-primary w-100 bg-blue">Checkout</a>
                    <?php } else { ?>
                        <script>alert('You must add a product to proceed.');</script>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const incrementButtons = document.querySelectorAll('.increment');
    const decrementButtons = document.querySelectorAll('.decrement');

    function updateQuantity(productId, newQuantity) {
        if (newQuantity < 1) {
            newQuantity = 1; // Ensure quantity doesn't go below 1
        }
        
        // Make an AJAX request to update the quantity
        fetch('update_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity_input=${newQuantity}`
        })
        .then(response => response.text())
        .then(data => {
            // Update the total price on the page
            document.getElementById('total-price').innerText = data;

            // Optionally, update the item's total price if needed
            const itemTotalElement = document.querySelector(`.item-total-price[data-id="${productId}"]`);
            itemTotalElement.innerText = `₱${(newQuantity * itemTotalElement.dataset.price).toFixed(2)}`;
        });
    }

    quantityInputs.forEach(input => {
        input.addEventListener('change', function () {
            const productId = this.dataset.id;
            const newQuantity = parseInt(this.value);
            updateQuantity(productId, newQuantity);
        });
    });

    incrementButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.id;
            const input = document.querySelector(`input[data-id="${productId}"]`);
            let newQuantity = parseInt(input.value) + 1;
            input.value = newQuantity;
            updateQuantity(productId, newQuantity);
        });
    });

    decrementButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.id;
            const input = document.querySelector(`input[data-id="${productId}"]`);
            let newQuantity = parseInt(input.value) - 1;
            if (newQuantity < 1) newQuantity = 1;
            input.value = newQuantity;
            updateQuantity(productId, newQuantity);
        });
    });
});
</script>

<script src="bootstrap.min.js"></script>
</body>
</html>
    