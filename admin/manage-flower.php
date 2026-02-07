<?php 
include '../db_connection.php';

?>

<?php include './partials/top.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Table</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <style>
        body {
            background-color: #ffe6f2; /* Pastel pink background */
        }
        h1, h2 {
            color: #ff99cc; /* Pastel pink heading color */
        }
        .btn-add {
            background-color: #ffccdd;
            color: #fff;
            border: none;
            padding: 10px 20px;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-weight: bold;
            border-radius: 5px;
        }
        .btn-add:hover {
            background-color: #ffb3c6;
            text-decoration: none;
        }
        .table thead {
            background-color: #ff99cc; /* Pastel pink table header */
            color: #fff;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #ffe6f2; /* Light pastel pink for odd rows */
        }
        .table-striped tbody tr:nth-of-type(even) {
            background-color: #fff; /* White for even rows */
        }
        .la-trash, .la-edit {
            font-size: 2rem;
            color: #ff99cc;
        }
        .la-trash:hover, .la-edit:hover {
            color: #ff6699; /* Darker pastel pink on hover */
        }
    </style>
    <?php 
    // Session messages for various actions
    if(isset($_SESSION['add'])) {
        echo $_SESSION['add'];
        unset($_SESSION['add']);
    }
    if(isset($_SESSION['remove'])) {
        echo $_SESSION['remove'];
        unset($_SESSION['remove']);
    }
    if(isset($_SESSION['delete'])) {
        echo $_SESSION['delete'];
        unset($_SESSION['delete']);
    }
    if(isset($_SESSION['upload'])) {
        echo $_SESSION['upload'];
        unset($_SESSION['upload']);
    }
    if(isset($_SESSION['failed-remove'])) {
        echo $_SESSION['failed-remove'];
        unset($_SESSION['failed-remove']);
    }
    if(isset($_SESSION['update'])) {
        echo $_SESSION['update'];
        unset($_SESSION['update']);
    }
    ?>
</head>
<body>
    
    <h1 class="text-center my-4">MANAGE FLOWERS</h1>
    <div class="container my-4">
        <h2 class="text-center">Product List</h2>
        <a href="./add-flower.php" class="btn-add" style="color:black;">Add Flower</a>
        <div class="table-responsive">
            <table class="table  table-hover mt-5">
                <thead class="table-danger">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Image</th>
                        <th scope="col">Title</th>
                        <th scope="col">Description</th>
                        <th scope="col">Keywords</th>
                        <th scope="col">Category</th>
                        <th scope="col">Stocks</th>
                        <th scope="col">Price</th>
                        <th scope="col">Update</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $select_query = "SELECT p.product_id, p.product_title, p.product_description, p.product_keywords, c.category_title, p.product_image, p.product_price, p.stock
                    FROM product p 
                     INNER JOIN categories c ON p.category_id = c.category_id 
                     ORDER BY p.product_title;";
                $result_query = mysqli_query($conn, $select_query);
                $count = 1;
                while($row = mysqli_fetch_assoc($result_query)) {
                    $product_id = $row['product_id'];
                    $product_title = $row['product_title'];
                    $product_description = $row['product_description'];
                    $product_keywords = $row['product_keywords'];
                    $product_category = $row['category_title'];
                    $product_image = $row['product_image'];
                    $product_price = $row['product_price'];
                    $product_stocks = $row['stock'];
                    

                    echo "<tr>
                            <th scope='row'>{$count}</th>
                            <td><img src='product_images/{$product_image}' alt='{$product_title}' class='img-thumbnail' width='100'></td>
                            <td>{$product_title}</td>
                            <td>{$product_description}</td>
                            <td>{$product_keywords}</td>
                            <td>{$product_category}</td>
                            <td>{$product_stocks}</td>
                            <td>\${$product_price}</td>
                            <td><a class='nav-link' href='./update-flower.php?id={$product_id}'><i class='las la-edit'></i></a></td>
                            <td><a class='nav-link' href='./delete-flower.php?id={$product_id}' onclick='return confirm(\"Are you sure you want to delete this product?\");'><i class='las la-trash'></i></a></td>
                          </tr>";
                    $count++;
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
<?php 
include './partials/buttom.php';
?>
