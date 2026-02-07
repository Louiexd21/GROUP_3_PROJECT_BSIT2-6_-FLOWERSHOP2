<?php
session_start();
include('../db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_request'])) {
    $email = trim($_POST['email']);

    // Check if email exists in the database
    $query = "SELECT * FROM user_table WHERE email_address = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email exists, proceed to reset password
        $_SESSION['reset_email'] = $email;
        header('Location: reset_password.php');
        exit();
    } else {
        $error_message = "No account found with this email address.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background-color: lightcoral;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 50%;
            
        }
        .form-group label {
            color: #333;
        }
        .alert {
            font-size: 0.9rem;
        }
        .btn{
            cursor: pointer;
        }
        
        
    </style>
</head>
<body>
    
    <div class="container d-flex justify-content-center  align-items-center shadow">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-8 col-md-6 col-lg-8 p-4">
                <h2 >Forgot Password</h2>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" placeholder="Enter your email address" required>
                    </div>
                    <button type="submit" name="reset_request" class="btn btn-primary mt-2 m-auto">Submit</button>
                    <?php
                    if (isset($error_message)) {
                        echo '<div class="alert alert-danger mt-3 shadow">' . $error_message . '</div>';
                    }
                    ?>
                </form>
            </div>
        </div>
    </div>
    <script src="../bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
