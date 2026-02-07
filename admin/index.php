<?php 
include '../db_connection.php';

include('partials/top.php'); 
?>
<style>
    .mid {
        background-color: #ffe4e6; /* Pastel pink background */
        padding: 50px 0;
    }

    .wrapper {
        width: 80%;
        margin: 0 auto;
    }

    h1 {
        color: #ff6392; /* A deeper shade of pastel pink */
    }

    .col-4 {
        background-color: #ffcad4; /* Card background pastel pink */
        padding: 20px;
        margin: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        cursor: pointer;
    }

    .col-4:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .text-center {
        text-align: center;
    }

    .clearfix {
        clear: both;
    }
</style>
<div class="container mt-5">
    <h1 class="text-center mb-4">ADMIN DASHBOARD</h1>
    <?php
        if(isset($_SESSION['login'])) {
            echo '<div class="alert alert-success text-center">' . $_SESSION['login'] . '</div>';
            unset($_SESSION['login']);
        }
    ?>
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card mb-4 py-5" style="background-color: #FFD1DC;">
                <div class="card-body">
                    <?php 
                    $select_query = "SELECT SUM(total_amount) AS total_sales FROM orders";
                    $result = mysqli_query($conn, $select_query);
                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $total_sales = $row['total_sales'];
                    } 
                    echo "<h1>₱$total_sales</h1>";
                    ?>
                    <p class="card-text">Total Sales</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 py-5 shadow" style="background-color: #FFD1DC;">
                <div class="card-body">
                    <?php 
                    $sql = "SELECT COUNT(user_id) AS total_customers FROM user_table WHERE role = 'user'";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $total_customers = $row['total_customers'];
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                    echo "<h1>$total_customers</h1>";
                    ?>
                    <p class="card-text">Customers</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 py-5 shadow" style="background-color: #FFD1DC;">
                <div class="card-body">
                    <?php 
                    $sql = "SELECT SUM(total_products) AS total_products FROM orders";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $total_products = $row['total_products'];
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                    echo "<h1>$total_products</h1>";
                    ?>
                    <p class="card-text">Total Products Sold</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 py-5 shadow" style="background-color: #FFD1DC;">
                <div class="card-body">
                     <?php 
                    $sql = "SELECT COUNT(category_id) AS total_categories FROM categories";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $total_categories = $row['total_categories'];
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                    echo "<h1>$total_categories</h1>";
                    ?>
                    <p class="card-text">Categories</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4 py-5 shadow" style="background-color: #FFD1DC;">
                <div class="card-body">
                     <?php

                    $sql = "SELECT SUM(product_id) AS total_products FROM product";
                    $result = mysqli_query($conn, $sql);
                    
                    if ($result) {
                        $row = mysqli_fetch_assoc($result);
                        $total_products = $row['total_products'];
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                    echo "<h1>$total_products</h1>";
                    ?>
                    <p class="card-text">Total Products</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4 py-5 shadow" style="background-color: #FFD1DC;">
                <div class="card-body">
            <?php  $best_selling_query = "SELECT p.product_title, SUM(oi.quantity) AS total_quantity
                FROM order_items oi
                    INNER JOIN product p ON oi.product_id = p.product_id
                    GROUP BY p.product_title
                    ORDER BY total_quantity DESC
                    LIMIT 1";
                $result = mysqli_query($conn, $best_selling_query);
                if($result){
                    $row = mysqli_fetch_assoc($result);
                    $best_selling = $row['total_quantity'];
                    $product_title = $row['product_title'];
                }
                ?>
                
                    <p class="card-text">Best Selling with <?php echo $best_selling ?> Sold</p>
                    <h1><?php echo $product_title ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>
    <?php include('partials/buttom.php'); ?>
