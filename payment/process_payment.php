<?php
session_start();
include('../db_connection.php');

function getCartTotals($conn, $user_id) {
    $sql = "SELECT product.product_id, product.product_price, cart.quantity
            FROM cart
            JOIN product ON cart.product_id = product.product_id
            WHERE cart.user_id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total_price = 0;
    $total_products = 0;

    while ($row = $result->fetch_assoc()) {
        $total_price += $row['quantity'] * $row['product_price'];
        $total_products += $row['quantity'];
    }

    $stmt->close();

    return [
        'total_items' => $total_products,
        'total_price' => $total_price
    ];
}

$conn->begin_transaction(); // Start a transaction

try {
    $user_id = $_SESSION['user_id'];
    $address_id = $_SESSION['address_id'];
    $payment_method = $_POST['payment_method'];

    if (!isset($user_id) || !isset($address_id) || !isset($payment_method)) {
        header('Location: billing_address.php');
        exit();
    }

    // Calculate totals
    $totals = getCartTotals($conn, $user_id);
    $total_products = $totals['total_items'];
    $total_price = $totals['total_price'];

    $invoice_number = mt_rand();
    $order_date = date('Y-m-d H:i:s');

    // Insert order details
    $sql = "INSERT INTO orders (user_id, address_id, payment_method, total_products, total_amount, invoice_number, order_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisidss", $user_id, $address_id, $payment_method, $total_products, $total_price, $invoice_number, $order_date);

    if (!$stmt->execute()) {
        throw new Exception("Error inserting order: " . $stmt->error);
    }

    // Get the newly created order ID
    $order_id = $stmt->insert_id;

    // Fetch cart items
    $cart_items_sql = "SELECT product_id, product_title, product_price, product_image, quantity 
                       FROM cart WHERE user_id = $user_id";
    $result_cart = $conn->query($cart_items_sql);

    if (!$result_cart) {
        throw new Exception('Error fetching cart items: ' . $conn->error);
    }

    // Insert each cart item into order_items and update stock
    while ($cart_item = $result_cart->fetch_assoc()) {
        $product_id = $cart_item['product_id'];
        $product_title = $conn->real_escape_string($cart_item['product_title']);
        $product_price = $cart_item['product_price'];
        $quantity = $cart_item['quantity'];
        $product_image = $conn->real_escape_string($cart_item['product_image']);

        // Insert order items
        $insert_order_item_sql = "INSERT INTO order_items (order_id, product_id, product_title, product_image, quantity, price) 
                                  VALUES ($order_id, $product_id, '$product_title', '$product_image', $quantity, $product_price)";
        if (!$conn->query($insert_order_item_sql)) {
            throw new Exception('Error inserting order item: ' . $conn->error);
        }

        // Update stock
        $update_stock_sql = "UPDATE product SET stock = stock - $quantity WHERE product_id = $product_id";
        if (!$conn->query($update_stock_sql)) {
            throw new Exception('Error updating stock: ' . $conn->error);
        }
    }

    // Delete cart items after successful order insertion
    $delete_cart_sql = "DELETE FROM cart WHERE user_id = $user_id";
    if (!$conn->query($delete_cart_sql)) {
        throw new Exception('Error deleting cart items: ' . $conn->error);
    }

    $conn->commit(); // Commit the transaction

    // Success message
    echo "<script>alert('Successfully ordered');</script>";
    echo "<script>setTimeout(function() {
        window.location.href = '../index.php';
    }, 500);</script>";

} catch (Exception $e) {
    $conn->rollback(); // Rollback the transaction on failure
    die("Transaction failed: " . $e->getMessage());
}

$stmt->close();
$conn->close();
?>
