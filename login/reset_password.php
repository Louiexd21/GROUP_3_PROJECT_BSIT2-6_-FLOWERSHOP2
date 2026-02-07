<?php
session_start();
include('../db_connection.php');

if (!isset($_SESSION['reset_email'])) {
    header('Location: forgot_password.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_password'])) {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if ($new_password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        // Update the password in the database
        $query = "UPDATE user_table SET password = ? WHERE email_address = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            $success_message = "Password has been reset successfully. <a href='./index.php'>Login</a>";
            unset($_SESSION['reset_email']); // Clear session email
        } else {
            $error_message = "Error updating password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../styles.css  ">
    <link rel="stylesheet" href="../bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa; /* Light grey background */
        }
        .container {
            width: 50%;
            background-color: pink;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }
        .btn-primary:hover {
            background-color: #e6b0b0;
            border-color: #e6b0b0;
        }
        .form-group label {
            font-weight: bold;
            color: #555;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-50">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-8 col-md-6 col-lg-8 p-4">
                <h2>Reset Password</h2>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" name="new_password" id="new_password" placeholder="Enter new password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="mb-3" name="confirm_password" id="confirm_password" placeholder="Confirm new password" required>
                    </div>
                    <button type="submit" name="reset_password" class="btn btn-primary mx-5">Reset Password</button>
                    <?php
                    if (isset($error_message)) {
                        echo '<div class="alert alert-danger mt-3">' . $error_message . '</div>';
                    }
                    if (isset($success_message)) {
                        echo '<div class="alert alert-success mt-3">' . $success_message . '</div>';
                    }
                    ?>
                </form>
            </div>
        </div>
    </div>
    <script src="../bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
