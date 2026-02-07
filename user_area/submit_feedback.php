<?php
// Include your database connection
include '../db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $order_id = $_POST['order_id'];
    $user_name = $_POST['user_name'];
    $user_email = $_POST['user_email'];
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    // Fetch the user_id based on the email or other unique identifier
    $query_get_user_id = "SELECT user_id FROM user_table WHERE email_address = '$user_email'";
    $result_get_user_id = mysqli_query($conn, $query_get_user_id);
    
    if (mysqli_num_rows($result_get_user_id) > 0) {
        $row_user = mysqli_fetch_assoc($result_get_user_id);
        $user_id = $row_user['user_id'];

        // Insert the feedback into the feedback table
        $query_insert_feedback = "INSERT INTO feedback (order_id, user_id, rating, description, feedback_date) 
                                  VALUES ('$order_id', '$user_id', '$rating', '$feedback', NOW())";
        $result_insert_feedback = mysqli_query($conn, $query_insert_feedback);

        if ($result_insert_feedback) {
            echo "<script>alert('Feedback submitted successfully!')</script>";
            // Optionally, redirect the user to another page or show a success message
            header("Location: user_dashboard1.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "User not found.";
    }
} else {
    echo "Invalid request.";
}
?>
