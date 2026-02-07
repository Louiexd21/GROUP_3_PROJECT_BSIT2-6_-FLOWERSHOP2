<?php
include '../db_connection.php';

// add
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

// Delete category
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    $delete_query = "DELETE FROM categories WHERE category_id = $delete_id";
    $result_delete = mysqli_query($conn, $delete_query);
    if($result_delete){
        echo "<script>alert('Category has been deleted successfully!')</script>";
        echo "<script>window.location.href='manage-cateogry.php'</script>";
    }
}

// Update category
if(isset($_POST['update_cat'])){
    $cat_id = $_POST['cat_id'];
    $category_title = $_POST['cat_title'];
    
    $update_query = "UPDATE categories SET category_title = '$category_title' WHERE category_id = $cat_id";
    $result_update = mysqli_query($conn, $update_query);
    if($result_update){
        echo "<script>alert('Category has been updated successfully!')</script>";
        echo "<script>window.location.href='manage-cateogry.php'</script>";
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
            background-color: #fde8e8; 
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #ff69b4; 
            text-align: center;
            margin-bottom: 20px;
        }

        .table thead {
            background-color: #ffc0cb; 
            color: #fff;
        }

        .btn-danger {
            background-color: #ff85c0; 
            border: none;
        }

        .btn-danger:hover {
            background-color: #ff69b4; 
        }

        .btn-warning {
            background-color: #ffd1dc; 
            border: none;
            color: #fff;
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

<div class="container mt-5">
    <h2 class="text-center mb-4" style="color: #ff69b4;">Manage Categories</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <button type="button" class="btn-add-category" data-bs-toggle="modal" data-bs-target="#insertCategoryModal">
        Add New Category</button>
            <?php
            $select_query = "SELECT * FROM categories";
            $result_select = mysqli_query($conn, $select_query);

            while($row = mysqli_fetch_assoc($result_select)){
                echo "<tr>
                    <td>{$row['category_id']}</td>
                    <td>{$row['category_title']}</td>
                    <td>
                        <a href='manage-cateogry.php?delete={$row['category_id']}' class='btn btn-danger btn-sm'>Delete</a>
                        <button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#updateModal{$row['category_id']}'>Update</button>
                    </td>
                </tr>";
                
                // Modal for updating category
                echo "
                <div class='modal fade' id='updateModal{$row['category_id']}' tabindex='-1' aria-labelledby='updateModalLabel' aria-hidden='true'>
                  <div class='modal-dialog'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title' id='updateModalLabel'>Update Category</h5>
                        <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                      </div>
                      <div class='modal-body'>
                        <form action='manage-cateogry.php' method='post'>
                            <input type='hidden' name='cat_id' value='{$row['category_id']}'>
                            <div class='mb-3'>
                                <label for='cat_title' class='form-label'>Category Title</label>
                                <input type='text' class='form-control' id='cat_title' name='cat_title' value='{$row['category_title']}' required>
                            </div>
                            <button type='submit' class='btn btn-primary' name='update_cat'>Update Category</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>";
            }
            ?>
        </tbody>
    </table>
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

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

