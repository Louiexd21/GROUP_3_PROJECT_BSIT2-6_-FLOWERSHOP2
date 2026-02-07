<?php 
include '../db_connection.php';
include './partials/top.php';   

if(isset($_POST['insert_product'])){
    $product_title = $_POST['product_title'];
    $product_description = $_POST['description'];
    $product_keyword = $_POST['keyword'];
    $product_category = $_POST['product_category'];
    $product_price = $_POST['product_price'];
    $stocks = $_POST['stocks'];
    $product_status = "true";

    $product_image = $_FILES['product_image']['name'];

    // accessing image tmp name
    $temp_image = $_FILES['product_image']['tmp_name'];

    if($product_title == '' or $product_description=='' or $product_keyword =='' or $product_category == '' or $product_price == '' or $product_image == '' or $stocks == ''){
        echo "<script>alert('Please fill all the available fields')</script>";
        exit();
    } else {
        move_uploaded_file($temp_image,"./product_images/$product_image");

        $insert_products = "INSERT INTO product (product_title, product_description, product_keywords, category_id, product_image,product_price, date, status, stock) 
                            VALUES ('$product_title', '$product_description', '$product_keyword', '$product_category', '$product_image','$product_price', NOW(), '$product_status', '$stocks')";
        $result_query = mysqli_query($conn, $insert_products);
        if($result_query){
             echo "<script>alert('Successfully inserted the products')</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css";>

    <style>
        body {
            background-color: #f7f5f2;
            font-family: 'Arial', sans-serif;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: 50px auto;
        }

        h1.text-center {
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: #e91e63;
            text-transform: uppercase;
            font-weight: bold;
            text-shadow: 2px 2px 5px rgba(233, 30, 99, 0.3);
        }

        .form-label {
            font-weight: bold;
            color: #333;
            font-size: 18px;
        }

        .form-outline{
            padding-left: 10px;
            width: 450;
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e91e63;
            padding: 10px;
            font-size: 1rem;
            width: 120%;
            transition: border-color 0.3s ease-in-out;
        }

        .form-control:focus {
            border-color: #d81b60;
            box-shadow: none;
        }

        .btn-info {
            background-color: #fff;
            border-color: #e91e63;
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 8px rgba(233, 30, 99, 0.4);
        }

        .btn-info:hover {
            background-color: #e91e63;
            color: white;
        }

        .product_category {
            height: 45px;
            border-radius: 10px;
            border: 2px solid #e91e63;
            padding: 10px;
            font-size: 1rem;
            background-color: #fff;
            transition: border-color 0.3s ease-in-out;
        }

        .product_category:focus {
            border-color: #d81b60;
            box-shadow: none;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                max-width: 100%;
            }
        }


    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center">Insert Products</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <!-- title -->
            <div class="form-outline ">
                <label for="product_title" class="form-label">Product title</label>
                <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter product title" autocomplete="off" required="required">
            </div>
            <!-- Description -->
            <div class="form-outline ">
                <label for="description" class="form-label">Description</label>
                <input type="text" name="description" id="description" class="form-control" placeholder="Enter product product description" autocomplete="off" required="required">
            </div>
            <div class="form-outline ">
                <label for="keyword" class="form-label">Product Keyword</label>
                <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Enter product product Keyword" autocomplete="off" required="required">
            </div>
            <div class="form-outline ">
               <select name="product_category" id="" class="product_category">
                <?php 
                $select_query = "SELECT * FROM categories";
                $result_query =mysqli_query($conn, $select_query);
                while($row = mysqli_fetch_array($result_query)){
                    $category_title = $row['category_title'];
                    $category_id = $row['category_id'];
                    echo "<option value='$category_id'>$category_title</option>";
                }
                ?>
               </select>
            </div>
            <!-- Images -->
            <div class="form-outline ">
                <label for="keyword" class="form-label">Product Image</label>
                <input type="file" name="product_image" id="product_image" class="form-control"   required="required">
            </div>
            <!-- Price -->
             
            <!-- Price -->
             <div class="form-outline">
                <label for="product_price" class="form-label">Product Price</label>
                <input type="number" name="product_price" id="product_price" class="form-control" placeholder="Enter product price" autocomplete="off" required="required">
            </div>
            <div class="form-outline">
                <label for="stocks" class="form-label">Product Stocks</label>
                <input type="number" name="stocks" id="stocks" class="form-control" placeholder="Enter  stocks" autocomplete="off" required="required">
            </div>

            <div class="form-outline d-flex justify-content-between">
                <input type="submit" name="insert_product" id="insert_product" class="btn btn-info" value="Insert Product">
               <a href="manage-flower.php" class="btn btn-info">Cancel</button></a>
            </div>
        </form>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>