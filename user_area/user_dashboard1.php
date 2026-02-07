<?php
session_start();
include '../db_connection.php';

// Check if user_id is set in the session
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('No user ID found in session. Please log in again.')</script>";
    echo "<script> setTimeout(function() {
        window.location.href = '../login/index.php';
    }, 500); </script> ";
    

}

// Assign the session user_id to a variable
$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT fname, lname, username, email_address, phone_number, user_image FROM user_table WHERE user_id=?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows === 0) {
    die('No user found with the provided user ID.');
}

$user = $user_result->fetch_assoc();
$stmt->close();

// Fetch user's default address
$sql = "
    SELECT house_number, street, barangay, city, province, zip_code, region, country 
    FROM addresses_table
    WHERE user_id = ? AND is_default = 1
";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$address_result = $stmt->get_result();

$address = $address_result->num_rows > 0 ? $address_result->fetch_assoc() : null;
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="user_dashboard1.css">
    <link rel="stylesheet" href="../bootstrap.min.css">
</head>
<body>
    <input type="checkbox" id="nav-toggle">
    <div class="sidebar">
        <div class="sidebar-brand">
            <h1 class="d-flex justify-content-around"><span ><a href="../index.php"><img src="../images/bloom1.png" class="logo" alt="" width="50%"></a></span><span>Blooms</span></h1>
        </div>
        <div class="sidebar-menu">
            <ul>
                <!-- <li>
                    <a href="#" class="active nav-link" onclick="showSection('dashboard', event)"><span class="las la-igloo"></span>
                    <span>Dashboard</span></a>
                </li> -->
                <li>
                    <a href="#" class="nav-link" onclick="showSection('profile', event)"><span class="las la-user-circle"></span>
                    <span>Profile</span></a>
                </li>
                <li>
                    <a href="#" class="nav-link" onclick="showSection('my-orders', event)"><span class="las la-shopping-cart"></span>
                    <span>My Orders</span></a>
                </li>
                <li>
                    <a href="#" class="nav-link" onclick="showSection('order-items',event)"><span class="las la-history"></span>
                    <span>Items Order</span></a>
                </li>
                <li>
                    <a href="#" class="nav-link" onclick="showSection('order-history',event)"><span class="las la-history"></span>
                    <span>Order History</span></a>
                </li>
                <li>
                <a href="#" class="nav-link" onclick="showSection('delete-account', event)"><span class="las la-trash"></span>
                <span>Delete Account</span></a>

                </li>
                <li>
                    <a href="./logout.php" class="nav-link"><span class="las la-sign-in-alt"></span>
                    <span>Logout</span></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <header>
            <h1>
                <label for="nav-toggle">
                    <span class="las la-bars"></span>
                </label>
                Profile
            </h1>
            <li class = "nav-item px-2 py-2">
                        <a class = "nav-link text-uppercase text-dark" href = "../index.php">home</a>
            </li>
            <div class="user-wrapper">
                <img src="../login/user_images/<?php echo htmlspecialchars($user['user_image']); ?>" width="50px" height="50px" alt="">
                <div>
                    <h4><?php echo htmlspecialchars($user['username']); ?> </h4>
                    <small>User Dashboard</small>
                </div>
            </div>
        </header>

        <main>
            <!-- HTML Profile and Address Display -->
        <div id="profile" class="content-section" style="display:none;">
            <div class="container">
                <h2 class="text-center">User Profile</h2>
                <div class="row d-flex">
            <!-- Profile Image -->  
             <div class="col-lg-3 text-center">
                <form action="">
                <img src="../login/user_images/<?php echo htmlspecialchars($user['user_image']);?>" alt="Profile Image" class="rounded-circle shadow" width="200px" height="200px">
                    <!-- <button class="btn btn-primary edit-btn" id="edit-profile-btn" style="margin-top: 20px;">Edit Image</button> -->
                </form>
                <h4 class="pt-3 text-uppercase"><strong><?php echo htmlspecialchars($user['fname']); ?></strong> <strong><?php echo htmlspecialchars($user['lname']); ?></strong></h4>
            </div>
            <!-- Profile Information -->
            <div class="col-lg-9" id="profile-display">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="f_name">First Name:</label><br>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="l_name">Last Name:</label><br>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>" readonly>
                                            </div>
                                        </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="l_name">Username:</label><br>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                                </div>
                                            </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone_number">Phone Number:</label><br>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['phone_number']); ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">Email:</label><br>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['email_address']); ?>" readonly>
                                            </div>
                                        </div>

                                                <!-- Display Address Info -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="region">Region:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['region']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="postal_code">Postal Code:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['zip_code']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="province">Province:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['province']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city">City/Municipality:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['city']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="brgy">Barangay:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['barangay']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="street">Street:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['street']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="house_number">House Number:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['house_number']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="country">Country:</label><br>
                                                <input type="text" class="form-control" value="<?php if ($address) { echo htmlspecialchars($address['country']); } else { ''; } ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-4 d-flex justify-content-center">
                                            <button class="btn btn-primary edit-btn" id="edit-profile-btn" style="margin-top: 32px;">Edit Details</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <!-- Address Form (for updating or adding a new address) -->
                    <form id="profile-edit-form" style="display: none;" method="POST" class="col-lg-9" action="update_profile.php" enctype="multipart/form-data">
                    <div class="container">
                        <div class="row">
                            <!-- Existing Fields -->
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="profile_image">Profile Image</label>
                                    <input type="file" class="form-control" id="profile_image" name="profile_image">
                                </div>
                             </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name:</label>
                                    <input type="text" class="form-control" id="first_name" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name:</label>
                                    <input type="text" class="form-control" id="last_name" name="lname" value="<?php echo htmlspecialchars($user['lname']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email_address">Email</label>
                                    <input type="text" class="form-control" id="email_address" name="email_address" value="<?php echo htmlspecialchars($user['email_address']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone_number">Phone Number:</label>
                                    <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Username:</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
                                </div>
                            </div>
                            <!-- Address Fields -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="region">Region:</label>
                                    <select name="region_id" id="region" class="form-control">
                                        <option value="">Select Region</option>
                                    </select>
                                    <input type="hidden" name="region_name" id="region_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="province">Province:</label>
                                    <select name="province_id" id="province" class="form-control">
                                        <option value="">Select Province</option>
                                    </select>
                                    <!-- <input type="hidden" name="province_name" id="province_name"> -->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="zip_code">Postal Code:</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $address['zip_code'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="municipality">Municipality:</label>
                                    <select name="municipality_id" id="municipality" class="form-control">
                                        <option value="">Select Municipality</option>
                                          <!-- Municipalities will be populated here -->
                                    </select>
                                    <!-- <input type="hidden" name="municipality_name" id="municipality_name"> -->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="barangay">Barangay:</label> 
                                    <select name="barangay_id" id="barangay"  class="form-control">
                                        <option value="">Select Barangay</option>
                                        <!-- Barangays will be populated here -->
                                    </select>
                                    <input type="hidden" name="barangay_name" id="barangay_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="zip_code">Zip Code:</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $address['zip_code'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="street">Street:</label>
                                    <input type="text" class="form-control" id="street" name="street" value="<?php echo $address['street'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="house_number">House Number:</label>
                                    <input type="text" class="form-control" id="house_number" name="house_number" value="<?php echo $address['house_number'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="country">Country:</label>
                                    <input type="text" class="form-control" id="country" name="country" value="<?php echo $address['country'] ?? ''; ?>">
                                </div>
                            </div>
                            <input type="hidden" name="region">
                            <input type="hidden" name="province">
                            <input type="hidden" name="municipality">
                            <input type="hidden" name="barangay">
                            <div class="d-flex justify-content-between mt-5">
                                <button type="submit" class="btn btn-primary save-btn">Save</button>
                                <button type="button" class="btn btn-secondary cancel-btn" id="cancel-edit-btn">Cancel</button>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        

            
                         <!-- My Orders Section -->
        <div id="my-orders" class="content-section" style="display:none;">
            <div class="table-container">
                <h2>Order Details</h2>
                <?php 
                    $user_id = $_SESSION['user_id'];
                    $get_user = "SELECT * FROM user_table WHERE user_id = $user_id";
                    $result = mysqli_query($conn,$get_user);
                    $row_fetch = mysqli_fetch_assoc($result);
                    $get_user_id = $row_fetch['user_id'];
                ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Order ID</th>
                                <th scope="col">Payment Method</th>
                                <th scope="col">Total Products</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Tracking Number</th>
                                <th scope="col">Order Date</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $get_orders = "SELECT * FROM orders WHERE user_id = $get_user_id";
                            $result_orders = mysqli_query($conn, $get_orders);
                            while ($row_orders = mysqli_fetch_assoc($result_orders)) {
                                $order_id = $row_orders['order_id'];
                                $order_payment_method = ucfirst($row_orders['payment_method']);
                                $order_total_products = $row_orders['total_products'];
                                $order_invoice = $row_orders['invoice_number'];
                                $order_status = $row_orders['status'];
                                $order_total_price = number_format($row_orders['total_amount'], 2);
                                $order_date = $row_orders['order_date'];
                                echo "<tr>
                                    <td>$order_id</td>
                                    <td>$order_payment_method</td>
                                    <td>$order_total_products</td>
                                    <td>$order_total_price</td>
                                    <td>$order_invoice</td>
                                    <td>$order_date</td>";

                                    if ($order_status == 'Delivered') {
                                        echo "<td>
                                                <form action='clean_up_orders.php' method='POST'>
                                                    <input type='hidden' name='order_id' value='$order_id'>
                                                    <button type='submit' class='btn btn-primary'>Confirm</button>
                                                </form>
                                              </td>";
                                    } else {
                                        echo "<td>$order_status</td>";
                                    }
                                
                                    echo "</tr>";
                                    }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Order items -->
        <div id="order-items" class="content-section mt-5" style="display:none;">
    <?php 
        $order_sql = "SELECT order_id, order_date, total_amount FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
        $order_result = $conn->query($order_sql);

        if ($order_result->num_rows > 0) {
            while ($order = $order_result->fetch_assoc()) {
                $order_id = $order['order_id'];
                $order_date = $order['order_date'];
                $total_amount = $order['total_amount'];

                echo "<h3>Order ID: $order_id | Date: $order_date | Total: $$total_amount</h3>";

                $order_items_sql = "SELECT product_id, product_title, product_image, quantity, price 
                                    FROM order_items WHERE order_id = $order_id";
                $order_items_result = $conn->query($order_items_sql);

                if ($order_items_result->num_rows > 0) {
                    echo "<div class='table-responsive'><table class='table table-bordered'>
                            <tr>
                                <th>Product Image</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>";

                    while ($item = $order_items_result->fetch_assoc()) {
                        $product_id = $item['product_id'];
                        $product_title = $item['product_title'];
                        $product_image = $item['product_image'];
                        $quantity = $item['quantity'];
                        $price = $item['price'];
                        $total_price = $quantity * $price;

                        echo "<tr>
                                <td><img src='../admin/product_images/$product_image' width='80' height='80'></td>
                                <td>$product_title</td>
                                <td>$quantity</td>
                                <td>$$price</td>
                                <td>$$total_price</td>
                            </tr>";
                    }

                    echo "</table></div><br>";
                } else {
                    echo "<p>No items found for this order.</p>";
                }
            }
        } else {
            echo "<p>No orders found.</p>";
        }
    ?>
</div>

            <?php
                $user_id = $_SESSION['user_id']; // Retrieve the user ID from the session

// Start transaction
                            mysqli_begin_transaction($conn, MYSQLI_TRANS_START_READ_WRITE);

                            try {
                                // Fetch delivered orders with their associated items
                                $get_delivered_orders_sql = "
                                    SELECT 
                                        o.order_id, o.user_id, o.address_id, o.payment_method, o.total_products, o.total_amount, 
                                        o.invoice_number, o.order_date, o.status, 
                                        oi.product_id, oi.product_title, oi.product_image, oi.quantity, oi.price
                                    FROM orders o
                                    INNER JOIN order_items oi ON o.order_id = oi.order_id
                                    WHERE o.user_id = $user_id AND o.status = 'Delivered'";
                                $result_delivered = mysqli_query($conn, $get_delivered_orders_sql);

                                if (!$result_delivered) {
                                    throw new Exception("Query failed: " . mysqli_error($conn));
                                }

                                $orders_processed = [];

                                if (mysqli_num_rows($result_delivered) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_delivered)) {
                                        $order_id = $row['order_id'];
                                        
                                        if (!in_array($order_id, $orders_processed)) {
                                            $orders_processed[] = $order_id;
                                            
                                            $total_products = $row['total_products'];
                                            $total_amount = $row['total_amount'];
                                            $status = $row['status'];
                                            $invoice_number = $row['invoice_number'];
                                            $payment_method = $row['payment_method'];
                                            $order_date = $row['order_date'];

                                            // Insert into order_history
                                            $insert_order_history = "INSERT INTO order_history 
                                                (order_id, user_id, payment_method, total_products, total_amount, invoice_number, order_date, status) 
                                                VALUES 
                                                ('$order_id', '$user_id', '$payment_method', '$total_products', '$total_amount', '$invoice_number', '$order_date', '$status')";
                                            $insert_result = mysqli_query($conn, $insert_order_history);

                                            if (!$insert_result) {
                                                throw new Exception("Insert failed: " . mysqli_error($conn));
                                            }

                                            // Insert into order_items_history
                                            $insert_order_items_history = "
                                                INSERT INTO order_items_history (order_id, product_id, product_title, product_image, quantity, price) 
                                                SELECT order_id, product_id, product_title, product_image, quantity, price 
                                                FROM order_items 
                                                WHERE order_id = $order_id";
                                            $insert_items_result = mysqli_query($conn, $insert_order_items_history);

                                            if (!$insert_items_result) {
                                                throw new Exception("Insert into order_items_history failed: " . mysqli_error($conn));
                                            }
                                        }
                                    }
                                }

                                // Commit the transaction if all queries succeeded
                                mysqli_commit($conn);
                            } catch (Exception $e) {
                                // Rollback transaction if any query failed
                                mysqli_rollback($conn);
                                echo "Error: " . $e->getMessage();
                            }
                            ?>

                            <?php 
                            $get_order_history_sql = "
                            SELECT 
                                oh.order_id, oh.payment_method, oh.total_products, oh.total_amount, 
                                oh.invoice_number, oh.order_date, oh.status 
                            FROM order_history oh 
                            WHERE oh.user_id = $user_id 
                            ORDER BY oh.order_date DESC";
                            $result_get_orders = mysqli_query($conn, $get_order_history_sql);

                            if (!$result_get_orders) {
                            die("Query failed: " . mysqli_error($conn));
                            }
                            ?>
                            <!-- Order History Section -->
                            <div id="order-history" class="content-section">
    <h2 class="text-center">Order History</h2>
    <p class="text-center">Your past orders.</p>

    <?php
    if (mysqli_num_rows($result_get_orders) > 0) {
        echo '<div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Payment Method</th>
                            <th scope="col">Total Products</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Tracking Number</th>
                            <th scope="col">Order Date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>';
        while ($order = mysqli_fetch_assoc($result_get_orders)) {
            $order_id = $order['order_id'];
            $payment_method = ucfirst($order['payment_method']);
            $total_products = $order['total_products'];
            $total_amount = number_format($order['total_amount'], 2);
            $invoice_number = $order['invoice_number'];
            $order_date = $order['order_date'];
            $status = $order['status'];

            echo "
            <tr>
                <td>$order_id</td>
                <td>$payment_method</td>
                <td>$total_products</td>
                <td>$$total_amount</td>
                <td>$invoice_number</td>
                <td>$order_date</td>
                <td>$status</td>
            </tr>";

            // Fetch and display the items for this order from order_items_history
            $get_order_items_sql = "
                SELECT 
                    oih.product_title, oih.product_image, oih.quantity, oih.price 
                FROM order_items_history oih 
                WHERE oih.order_id = $order_id";
            $order_items_result = mysqli_query($conn, $get_order_items_sql);

            if ($order_items_result && mysqli_num_rows($order_items_result) > 0) {
                echo "<tr>
                        <td colspan='7'>
                            <div class='table-responsive'>
                                <table class='table table-sm table-bordered'>
                                    <thead>
                                        <tr>
                                            <th>Product Image</th>
                                            <th>Product Name</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>";
                while ($item = mysqli_fetch_assoc($order_items_result)) {
                    $product_title = $item['product_title'];
                    $product_image = $item['product_image'];
                    $quantity = $item['quantity'];
                    $price = number_format($item['price'], 2);
                    $total_price = number_format($quantity * $item['price'], 2);

                    echo "<tr>
                            <td><img src='../admin/product_images/$product_image' width='80' height='80' class='img-fluid'></td>
                            <td>$product_title</td>
                            <td>$quantity</td>
                            <td>$$price</td>
                            <td>$$total_price</td>
                        </tr>";
                }
                echo "      </tbody>
                                </table>
                                <button class='btn btn-pastel' data-bs-toggle='modal' data-bs-target='#feedbackModal' data-order-id='$order_id'>Feedback</button>
                            </div>
                        </td>
                    </tr>";
            } else {
                echo "<tr><td colspan='7'>No items found for this order.</td></tr>";
            }
        }
        echo '</tbody></table></div>';
    } else {
        echo "<p>No order history found.</p>";
    }
    ?>
</div>
     <!-- Feedback Modal -->
                        <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="submit_feedback.php" method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="feedbackModalLabel">Order Feedback</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="order_id" id="order_id" value="">
                                            <div class="mb-3">
                                                <label for="userName" class="form-label">Full Name</label>
                                                <input type="text" class="form-control" id="userName" name="user_name" value="<?php echo $row_fetch['fname'];?> <?php $row_fetch['lname']; ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label for="userEmail" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="userEmail" name="user_email" value="<?php echo $row_fetch['email_address']; ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label for="rating" class="form-label">Rating</label>
                                                <div id="starRating" class="star-rating">
                                                    <input type="radio" name="rating" id="star5" value="5"><label for="star5" title="5 stars"></label>
                                                    <input type="radio" name="rating" id="star4" value="4"><label for="star4" title="4 stars"></label>
                                                    <input type="radio" name="rating" id="star3" value="3"><label for="star3" title="3 stars"></label>
                                                    <input type="radio" name="rating" id="star2" value="2"><label for="star2" title="2 stars"></label>
                                                    <input type="radio" name="rating" id="star1" value="1"><label for="star1" title="1 star"></label>
                                                </div>
                                        </div>
                                            <div class="mb-3">
                                                <label for="feedback" class="form-label">Feedback</label>
                                                <textarea class="form-control" id="feedback" name="feedback" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Submit Feedback</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


            <!-- Delete Account Section -->
            <div id="delete-account" class="content-section mb-5" style="display:none;">
                <div class="delete-section d-flex justify-content-center align-items-center flex-column mt-5  p-5">
                <h2>Delete Account</h2>
                <p>If you wish to delete your account.</p>
                <form action="delete_account.php" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                    <button type="submit" name="confirm_delete" class="btn-delete-account">Delete Account</button>
                </form>
                <a href="" class="btn mt-5">Cancel</a>
            </div>
        </div>

        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showSection(sectionId, event) {
            event.preventDefault();
    
        // Hide all sections
        var sections = document.querySelectorAll('.content-section');
        sections.forEach(function(section) {
        section.style.display = 'none';
    });
    
    // Remove active class from all sidebar links
    var links = document.querySelectorAll('.nav-link');
    links.forEach(function(link) {
        link.classList.remove('active');
    });

    // Show the selected section and add active class to the clicked link
    document.getElementById(sectionId).style.display = 'block';
    event.currentTarget.classList.add('active');
}

        document.getElementById('edit-profile-btn').addEventListener('click', function() {
        document.getElementById('profile-display').style.display = 'none';
        document.getElementById('profile-edit-form').style.display = 'block'; 
    });
       document.getElementById('cancel-edit-btn').addEventListener('click', function() {
        document.getElementById('profile-edit-form').style.display = 'none';
        document.getElementById('profile-display').style.display = 'block';
    });


        // Ensure Profile section is visible on page load
        document.addEventListener('DOMContentLoaded', function() {
            showSection('profile', new Event('load'));
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
$(document).ready(function() {
    // Load Regions
    $.ajax({
        url: 'get_regions.php',
        type: 'GET',
        success: function(data) {
            $('#region').append(data);
        }
    });

    // When a region is selected, load the corresponding provinces
    $('#region').change(function() {
        var region_name = $("#region option:selected").text(); // Get the region name

        // Set the region name in a hidden input
        $('input[name="region"]').val(region_name);

        var region_id = $(this).val(); // Get the region ID
        if (region_id) {
            $.ajax({
                url: 'get_provinces.php',
                type: 'GET',
                data: { region_id: region_id }, // Send region ID
                success: function(data) {
                    $('#province').removeAttr('disabled').html('<option value="">Select Province</option>' + data);
                    $('#municipality').attr('disabled', 'disabled').html('<option value="">Select Municipality</option>');
                    $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
                }
            });
        } else {
            $('#province').attr('disabled', 'disabled').html('<option value="">Select Province</option>');
            $('#municipality').attr('disabled', 'disabled').html('<option value="">Select Municipality</option>');
            $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
        }
    });

    // When a province is selected, load the corresponding municipalities
    $('#province').change(function() {
        var province_name = $("#province option:selected").text(); // Get the province name

        // Set the province name in a hidden input
        $('input[name="province"]').val(province_name);

        var province_id = $(this).val(); // Get the province ID
        if (province_id) {
            $.ajax({
                url: 'get_municipalities.php',
                type: 'GET',
                data: { province_id: province_id }, // Send province ID
                success: function(data) {
                    $('#municipality').removeAttr('disabled').html('<option value="">Select Municipality</option>' + data);
                    $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
                }
            });
        } else {
            $('#municipality').attr('disabled', 'disabled').html('<option value="">Select Municipality</option>');
            $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
        }
    });

    // When a municipality is selected, load the corresponding barangays
    $('#municipality').change(function() {
        var municipality_name = $("#municipality option:selected").text(); // Get the municipality name

        // Set the municipality name in a hidden input
        $('input[name="municipality"]').val(municipality_name);

        var municipality_id = $(this).val(); // Get the municipality ID
        if (municipality_id) {
            $.ajax({
                url: 'get_barangay.php',
                type: 'GET',
                data: { municipality_id: municipality_id }, // Send municipality ID
                success: function(data) {
                    $('#barangay').removeAttr('disabled').html('<option value="">Select Barangay</option>' + data);
                }
            });
        } else {
            $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
        }
    });

    // Handle the barangay selection
    $('#barangay').change(function() {
        var barangay_name = $("#barangay option:selected").text(); // Get the barangay name

        // Set the barangay name in a hidden input
        $('input[name="barangay"]').val(barangay_name);
    });
});

</script>
<script>
        // Pass the order ID to the modal when it's triggered
var feedbackModal = document.getElementById('feedbackModal');
feedbackModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget; // Button that triggered the modal
    var orderId = button.getAttribute('data-order-id'); // Extract info from data-* attributes

    // Update the modal's content with the order ID
    var orderIdInput = feedbackModal.querySelector('#order_id');
    orderIdInput.value = orderId;
});

</script>


</body>
</html>
         