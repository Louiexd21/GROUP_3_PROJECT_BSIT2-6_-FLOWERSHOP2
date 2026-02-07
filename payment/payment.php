<?php
session_start();

// Ensure the address ID is set
if (!isset($_POST['address_id'])) {
    // Redirect back to billing address page if not set
    header('Location: billing_address.php');
    exit();
}
function getCartTotals($conn, $user_id) {
    $sql = "SELECT SUM(cart.quantity) as total_items, SUM(cart.quantity * products.price) as total_price
            FROM cart
            JOIN products ON cart.product_id = products.id
            WHERE cart.user_id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $totals = $result->fetch_assoc();

    $stmt->close();

    return $totals;
}

// Database connection
include('../db_connection.php');

// Store address_id in session to ensure it's available on form submission
$_SESSION['address_id'] = $_POST['address_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Form</title>
    <link href=".//bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap.min.css">
    <link rel="manifest" href="../styles.css">
    <style>
        body {
            background-color: #ffe6f2;
            font-family: Arial, sans-serif;
        }

        .container-1 {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 600px;
            margin-top: 200px;

        }

        h3.title {
            color: #ff85a2;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-check-label {
            margin-left: 10px;
            font-size: 18px;
            color: #ff69b4;
        }

        .form-check-input {
            margin-top: 6px;
        }

        .btn-primary {
            background-color: #ff85a2;
            border-color: #ff69b4;
        }

        .btn-primary:hover {
            background-color: #ff69b4;
            border-color: #ff85a2;
        }

        img {
            max-width: 100px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container container-1 mb-5">
        <h3 class="title">Choose Payment Method</h3>
        <form method="post" action="process_payment.php">
            <!-- Hidden field to hold address_id -->
            <input type="hidden" name="address_id" value="<?php echo $_SESSION['address_id']; ?>">

            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" id="online" value="online" required>
                <label class="form-check-label" for="online">
                    <img src="./images/online_payment.png" alt="Online Payment">
                    Online Payment
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" required>
                <label class="form-check-label" for="cod">
                    <img src="./images/cod.jpg" alt="Cash on Delivery">
                    Cash on Delivery
                </label>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Submit Payment</button>
        </form>
    </div>
    <footer class = "bg-dark py-5">
        <div class = "container">
            <div class = "row text-white g-4">
                <div class = "col-md-6 col-lg-3">
                    <a class = "text-uppercase text-decoration-none brand text-white" href = "index.html">Bloom</a>
                    <p class = "text-white text-muted mt-3">We are more than just a flower shop. We are a community of flower lovers who believe in the magic of blooms. When you choose BlossomFlowerShop, you’re not just buying flowers; you’re sharing in our passion for beauty and joy.</p>
                </div>

                <div class = "col-md-6 col-lg-3">
                    <h5 class = "fw-light">Links</h5>
                    <ul class = "list-unstyled">
                        <li class = "my-3">
                            <a href = "#" class = "text-white text-decoration-none text-muted">
                                <i class = "fas fa-chevron-right me-1"></i> Home
                            </a>
                        </li>
                        <li class = "my-3">
                            <a href = "#collection" class = "text-white text-decoration-none text-muted">
                                <i class = "fas fa-chevron-right me-1"></i> Collection
                            </a>
                        </li>
                        <li class = "my-3">
                            <a href = "#about" class = "text-white text-decoration-none text-muted">
                                <i class = "fas fa-chevron-right me-1"></i> About Us
                            </a>
                        </li>
                    </ul>
                </div>

                <div class = "col-md-6 col-lg-3">
                    <h5 class = "fw-light mb-3">Contact Us</h5>
                    <div class = "d-flex justify-content-start align-items-start my-2 text-muted">
                        <span class = "me-3">
                            <i class = "fas fa-map-marked-alt"></i>
                        </span>
                        <span class = "fw-light">
                            Trece Martires City, Cavite
                        </span>
                    </div>
                    <div class = "d-flex justify-content-start align-items-start my-2 text-muted">
                        <span class = "me-3">
                            <i class = "fas fa-envelope"></i>
                        </span>
                        <span class = "fw-light">
                          <a href="mailto:BloomFlowers@gmail.com?subject=Inquiry&body=Hello, I would like to inquire about...">
                            bloom.support@gmail.com</a>
                        </span>
                    </div>
                    <div class = "d-flex justify-content-start align-items-start my-2 text-muted">
                        <span class = "me-3">
                            <i class = "fas fa-phone-alt"></i>
                        </span>
                        <span class = "fw-light">
                            +9786 6776 236
                        </span>
                    </div>
                </div>

                <div class = "col-md-6 col-lg-3">
                    <h5 class = "fw-light mb-3">Follow Us</h5>
                    <div>
                        <ul class = "list-unstyled d-flex">
                            <li>
                                <a href = "https://www.facebook.com/blooms.flowershop?mibextid=ZbWKwL" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href = "https://x.com/bloomsflower2?t=VaBOPQMJRGmWjA3EdJn9jQ&s=09" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href = "https://www.instagram.com/bloomflowershop2024?igsh=aXFzZ3VhY3ExeWR2" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href = "https://pin.it/4JPHUa00X" class = "text-white text-decoration-none text-muted fs-4 me-4">
                                    <i class = "fab fa-pinterest"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="../bootstrap.bundle.js"></script>
</body>

</html>