<?php
include '../db_connection.php';

// Check if the product ID is set in the URL
if(isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Delete the product from the database
    $delete_query = "DELETE FROM product WHERE product_id = $product_id";
    $result = mysqli_query($conn, $delete_query);

    if($result) {
        $_SESSION['delete'] = "Product deleted successfully!";
        header('location: index.php'); // Redirect back to the product list
    } else {
        $_SESSION['delete'] = "Failed to delete product.";
        header('location: manage-flower.php'); // Redirect back to the product list
    }
} else {
    header('location: index.php'); // Redirect if no product ID is provided
}
?>
