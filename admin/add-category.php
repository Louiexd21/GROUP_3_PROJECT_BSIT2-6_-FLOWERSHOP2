<?php
include '../db_connection.php';

if (isset($_POST['insert_cat'])) {
    $category_title = $_POST['cat_title'];

    $select_query = "SELECT * FROM categories WHERE category_title = '$category_title'";
    $result_select = mysqli_query($conn, $select_query);
    $number = mysqli_num_rows($result_select);
    if ($number > 0) {
        echo "<script>alert('This category is already present in the database!')</script>";
    } else {
        $insert_query = "INSERT INTO categories (category_title) VALUES ('$category_title')";
        $result = mysqli_query($conn, $insert_query);
        if ($result) {
            echo "<script>alert('Category has been inserted successfully!')</script>";
        }
    }
}

include './partials/top.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fde8e8; /* Light pastel pink */
            font-family: 'Arial', sans-serif;
        }

        .btn-add-category {
            background-color: #ff69b4; /* Bright pastel pink */
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            margin-bottom: 20px;
        }

        .btn-add-category:hover {
            background-color: #ff85c0; /* Lighter shade on hover */
        }

        .modal-header {
            background-color: #ffc0cb; /* Pastel pink */
            color: #fff;
            border-bottom: none;
        }

        .modal-content {
            border-radius: 10px;
        }

        .input-group-text {
            background-color: #ffc0cb; /* Pastel pink */
            border: none;
            color: #fff;
        }

        .form-control {
            border: 1px solid #ffc0cb; /* Pastel pink border */
        }

        .btn-submit {
            background-color: #ff69b4; /* Bright pastel pink */
            color: #fff;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #ff85c0; /* Lighter shade on hover */
        }
    </style>
</head>
<body>

<div class="container">
    <button type="button" class="btn-add-category" data-bs-toggle="modal" data-bs-target="#insertCategoryModal">
        Add New Category
    </button>

    <!-- Insert Category Modal -->
    <div class="modal fade" id="insertCategoryModal" tabindex="-1" aria-labelledby="insertCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="insertCategoryModalLabel">Insert Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post" class="mb-2">
                        <div class="input-group mb-3 w-100 mb-2">
                            <span class="input-group-text"><i class="fa-solid fa-receipt"></i></span>
                            <input type="text" name="cat_title" class="form-control" placeholder="Insert Category" aria-label="Category Title" required>
                        </div>
                        <div class="input-group w-100 mb-2">
                            <input type="submit" class="btn-submit" name="insert_cat" value="Insert Category">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
