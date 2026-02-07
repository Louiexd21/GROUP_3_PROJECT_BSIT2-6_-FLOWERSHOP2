<?php
include '../db_connection.php';

// Check if the product ID is set in the URL
if(isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch the product details based on the product ID
    $select_query = "SELECT * FROM product WHERE product_id = $product_id";
    $result_query = mysqli_query($conn, $select_query);
    $row = mysqli_fetch_assoc($result_query);

    // If the form is submitted, update the product
    if(isset($_POST['update_product'])) {
        $product_title = $_POST['product_title'];
        $product_description = $_POST['product_description'];
        $product_keywords = $_POST['product_keywords'];
        $product_category = $_POST['product_category'];
        $product_price = $_POST['product_price'];
        $product_stocks = $_POST['stocks'];
        $product_image = $_FILES['product_image']['name'];
        $image_tmp_name = $_FILES['product_image']['tmp_name'];
        $image_folder = 'images/'.$product_image;

        if(empty($product_image)) {
            $product_image = $row['product_image']; // Keep the old image if a new one isn't uploaded
        }

        // Update the product in the database
        $update_query = "UPDATE product SET 
            product_title = '$product_title',
            product_description = '$product_description',
            product_keywords = '$product_keywords',
            category_id = '$product_category',
            product_price = '$product_price',
            stock = $product_stocks,
            product_image = '$product_image'
            WHERE product_id = $product_id";

        $result = mysqli_query($conn, $update_query);

        if($result) {
            move_uploaded_file($image_tmp_name, $image_folder);
            $_SESSION['update'] = "Product updated successfully!";
            header('location: index.php'); // Redirect back to the product list
        } else {
            $_SESSION['update'] = "Failed to update product.";
        }
    }
} else {
    header('location: index.php'); // Redirect if no product ID is provided
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        body {
            background-color: #f7f5f2;
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        .container {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 600px;
            margin: 50px auto;
        }
        h2 {
            color: #e91e63;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .form-label {
            color: #4e4e4e;
            font-weight: 500;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus {
            border-color: #e91e63;
            box-shadow: 0 0 5px rgba(233, 30, 99, 0.5);
        }
        .btn-primary {
            background-color: #e91e63;
            border-color: #e91e63;
            border-radius: 25px;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #e91e63;
            color: white;
        }
        .mb-3 {
            margin-bottom: 1.5rem;
        }
        .form-control, .form-select {
            height: 45px;
        }
        .form-text {
            font-size: 0.9rem;
            color: #888;
        }
        .product-image-preview {
            margin-top: 10px;
            border-radius: 10px;
            border: 2px solid #eee;
            padding: 5px;
            width: 100px;
        }

        .product-category select{
            appearance: none;
            background: url('./images/circle-chevron-down-solid.svg') no-repeat right 10px center;
            background-size: 20px;
            padding-right: 40px;
            }
        .flower-background {
            background: linear-gradient(to right, #fbc2eb, #a18cd1);
            padding: 10px;
            border-radius: 15px;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <h2 class="text-center">Update Product</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="product_title" class="form-label">Title</label>
                <input type="text" name="product_title" class="form-control" value="<?php echo $row['product_title']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="product_description" class="form-label">Description</label>
                <textarea name="product_description" class="form-control" rows="5" required><?php echo $row['product_description']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="product_keywords" class="form-label">Keywords</label>
                <input type="text" name="product_keywords" class="form-control" value="<?php echo $row['product_keywords']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="product_category" class="form-label">Category</label>
                <select name="product_category" class="form-control" required>
                    <?php
                    // Fetch categories for the dropdown
                    $category_query = "SELECT * FROM categories";
                    $category_result = mysqli_query($conn, $category_query);
                    while($category = mysqli_fetch_assoc($category_result)) {
                        $selected = ($category['category_id'] == $row['category_id']) ? "selected" : "";
                        echo "<option value='{$category['category_id']}' $selected>{$category['category_title']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="product_price" class="form-label">Price</label>
                <input type="number" name="product_price" class="form-control" value="<?php echo $row['product_price']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="stocks" class="form-label">Product Stocks</label>
                <input type="number" name="stocks" class="form-control" value="<?php echo $row['stock']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="product_image" class="form-label">Image</label>
                <input type="file" name="product_image" class="form-control">
                <img src="images/<?php echo $row['product_image']; ?>" alt="" width="100" class="mt-2">
            </div>
            <div class="d-flex justify-content-between">
            <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
            <a href="manage-flower.php" class="btn btn-primary">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>
