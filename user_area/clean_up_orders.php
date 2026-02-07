<?php
include '../db_connection.php';
// Step 1: Delete order items associated with the orders marked for deletion
$delete_order_items_sql = "
    DELETE FROM order_items WHERE order_id IN (SELECT order_id FROM orders_to_delete);
";

if ($conn->query($delete_order_items_sql) === TRUE) {
    echo "Order items deleted successfully.<br>";
} else {
    echo "Error deleting order items: " . $conn->error . "<br>";
}

// Step 2: Delete the orders themselves
$delete_orders_sql = "
    DELETE FROM orders WHERE order_id IN (SELECT order_id FROM orders_to_delete);
";

if ($conn->query($delete_orders_sql) === TRUE) {
    echo "Orders deleted successfully.<br>";
} else {
    echo "Error deleting orders: " . $conn->error . "<br>";
}

// Step 3: Clean up the orders_to_delete table
$delete_orders_to_delete_sql = "
    DELETE FROM orders_to_delete;
";

if ($conn->query($delete_orders_to_delete_sql) === TRUE) {
    echo "orders_to_delete table cleaned up successfully.";
} else {
    echo "Error cleaning up orders_to_delete table: " . $conn->error;
}
header("Location: user_dashboard1.php");

$conn->close();
?>
