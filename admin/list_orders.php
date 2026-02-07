<?php  
include '../db_connection.php';
include 'partials/top.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Orders</title>
    <link rel="stylesheet" href="../bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .table-container {
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            max-width: 1200px;
            margin: 0 auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
            text-align: left;
            background-color: #ffeef2;
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #ffccd5;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #fff0f3;
        }
        tr:hover {
            background-color: #ffe5ec;
        }
        td {
            color: #555;
        }
        h2 {
            text-align: center;
            color: #e57373;
        }
        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            top: 50%;
            right: 10px; /* Adjust the right position for icon placement */
            transform: translateY(-50%);
            pointer-events: none; /* Ensure the icon doesn't block clicks on the select */
            color: #999; /* Icon color, adjust as needed */
        }

        .input-with-icon select {
            padding-right: 30px; /* Add padding to the right to make space for the icon */
        }
        .input-with-icon:hover{
            color: pink;
        }

    </style>
</head>
<body>
<div class="container mt-5">
    <h3 class="text-center">All Orders</h3>

    <!-- PHP to handle status update -->
    <?php 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $order_id = $_POST['order_id'];
        $new_status = $_POST['status'];
        
        // Update query to change the status
        $update_order_status = "UPDATE orders SET status = ? WHERE order_id = ?";
        $stmt = $conn->prepare($update_order_status);
        $stmt->bind_param("si", $new_status, $order_id);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>Status updated successfully
                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                    <span aria-hidden='true'>&times;</span>
                </button>
            </div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to update status: " . $conn->error . "</div>";
        }
        $stmt->close();
    }

    $get_orders = "SELECT * FROM orders";
    $result = mysqli_query($conn, $get_orders);
    $row_count = mysqli_num_rows($result);
    ?>

    <div class="table-responsive">
        <table class="table table-bordered mt-5">
            <thead style="background-color: #ffc0cb; color: #fff;">
                <tr>
                    <th>Order No.</th>
                    <th>Total Amount</th>
                    <th>Invoice number</th>
                    <th>Total Products</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            if ($row_count == 0) {
                echo "<tr><td colspan='8' class='table-danger text-center'>No orders yet</td></tr>";
            } else {
                $number = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $order_id = $row['order_id'];
                    $total_amount = $row['total_amount'];
                    $invoice_number = $row['invoice_number'];
                    $total_products = $row['total_products'];
                    $order_date = $row['order_date'];
                    $status = $row['status'];
                    $number++;
                    echo "
                    <tr>
                        <td>$number</td>
                        <td>$total_amount</td>
                        <td>$invoice_number</td>
                        <td>$total_products</td>
                        <td>$order_date</td>
                        <td>
                            <form method='post'>
                                <input type='hidden' name='order_id' value='$order_id'>
                                <div class='input-group'>
                                    <select name='status' class='form-control'>
                                        <option value='Pending' " . ($status == 'Pending' ? 'selected' : '') . ">Pending</option>
                                        <option value='To pay' " . ($status == 'To pay' ? 'selected' : '') . ">To Pay</option>
                                        <option value='To prepare' " . ($status == 'To prepare' ? 'selected' : '') . ">To prepare</option>
                                        <option value='Packed' " . ($status == 'Packed' ? 'selected' : '') . ">Packed</option>
                                        <option value='To ship' " . ($status == 'To ship' ? 'selected' : '') . ">To ship</option>
                                        <option value='Items handed to rider' " . ($status == 'Items handed to rider' ? 'selected' : '') . ">Items handed to rider</option>
                                        <option value='Arrives at logistics' " . ($status == 'Arrives at logistics' ? 'selected' : '') . ">Arrives at logistics</option>
                                        <option value='Ready to deliver' " . ($status == 'Ready to deliver' ? 'selected' : '') . ">Ready to deliver</option>
                                        <option value='Delivered' " . ($status == 'Delivered' ? 'selected' : '') . ">Delivered</option>
                                    </select>
                                </div>
                         <td><div class='input-group-append'>
                                        <button type='submit' class='btn btn-primary'>Update Status</button>
                                    </div></td>
                            </form>
                        </td>
                        <td><a href='' class='nav-link text-danger fs-5' onclick='return confirm(\"Are you sure you want to delete this order?\")'><i class='fa-solid fa-trash'></i></a></td>
                    </tr>";
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
  <script src="../bootstrap.bundle.js"></script>
</body>
</html>
<?php include('partials/buttom.php'); ?>
