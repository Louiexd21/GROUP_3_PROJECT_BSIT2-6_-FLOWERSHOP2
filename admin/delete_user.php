<?php
include('../db_connection.php');


if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // DELETE THE profile of the user
    $get_image_query = "SELECT user_image FROM user_table WHERE user_id = $user_id";
    $image_result = mysqli_query($conn, $get_image_query);
    $image_row = mysqli_fetch_assoc($image_result);
    $user_image = $image_row['user_image'];

    if ($user_image && file_exists("../login/user_images/$user_image")) {
        unlink("../login/user_images/$user_image"); // Delete the image file
    }

    //delete user address
    $delete_address_query = "DELETE FROM addresses_table WHERE user_id = $user_id";
    mysqli_query($conn, $delete_address_query);

    //delete user
    $delete_user_query = "DELETE FROM user_table WHERE user_id = $user_id";
    $delete_result = mysqli_query($conn, $delete_user_query);

    if ($delete_result) {
        header("Location: list_users.php?message=User deleted successfully");
    } else {
        header("Location: list_users.php?message=Failed to delete user");
    }
} else {
    // Redirect if no user ID is provided
    header("Location: list_users.php?message=No user ID provided");
}

// Close the database connection
mysqli_close($conn);
?>
