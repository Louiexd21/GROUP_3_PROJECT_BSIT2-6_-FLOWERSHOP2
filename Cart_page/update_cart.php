<?php
// include '../db_connection.php';
// $user_id = $_SESSION['user_id'];
// if (isset($_POST['product_id']) && isset($_POST['quantity_input'])) {
//     $product_id = $_POST['product_id'];
//     $new_quantity = (int)$_POST['quantity_input'];

//     if ($new_quantity < 1) {
//         $new_quantity = 1; 
//     }


//     $update_query = "UPDATE cart SET quantity = '$new_quantity' WHERE user_id = '$user_id' AND product_id = '$product_id'";
//     mysqli_query($conn, $update_query);

//     $total_price_query = "SELECT SUM(product_price * quantity) AS total_price FROM cart WHERE user_id = '$user_id'";
//     $result = mysqli_query($conn, $total_price_query);
//     $row = mysqli_fetch_assoc($result);


//     echo number_format($row['total_price'], 2);
// }

?>
