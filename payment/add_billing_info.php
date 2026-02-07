<?php
session_start();

// Database connection
include('../db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_address'])) {
    $user_id = $_SESSION['user_id'];
    $house_number = $_POST['house_number'];
    $street_address = $_POST['street_address'];
    $barangay = $_POST['barangay'];
    $city = $_POST['municipality'];
    $province = $_POST['province'];
    $zip_code = $_POST['zip_code'];
    $region = $_POST['region'];
    $country = $_POST['country'];

    $sql = "INSERT INTO addresses_table (user_id, house_number, street, barangay, city, province, zip_code, region, country, is_default) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param('issssssss', $user_id, $house_number, $street_address, $barangay, $city, $province, $zip_code, $region, $country);

        if ($stmt->execute()) {
            echo "Address added successfully!";
            header('Location: billing_info.php'); // Redirect to billing_info.php after adding the address
            exit();
        } else {
            echo "Error adding address: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Address</title>
    <link rel="stylesheet" href="paymentstyle.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<div class="container">
    <form id="paymentForm" method="post" action="add_billing_info.php">
        <div class="row">
            <div class="col">
                <h3 class="title" style="text-align: center;">Billing Address</h3>
                <div class="inputBox">
                    <label for="region">Region:</label>
                    <select name="region_id" id="region" class="form-control">
                        <option value="">Select Region</option>
                    </select>
                    <input type="hidden" name="region" id="region_name">
                </div>
                <div class="inputBox">
                    <label for="province">Province:</label>
                    <select name="province_id" id="province" class="form-control">
                        <option value="">Select Province</option>
                    </select>
                    <input type="hidden" name="province" id="province_name">
                </div>
                <div class="inputBox">
                    <label for="municipality">Municipality:</label>
                    <select name="city_id" id="municipality" class="form-control">
                        <option value="">Select Municipality</option>
                    </select>
                    <input type="hidden" name="municipality" id="municipality_name">
                </div>
                <div class="inputBox">
                    <label for="barangay">Barangay:</label>
                    <select name="barangay_id" id="barangay" class="form-control">
                        <option value="">Select Barangay</option>
                    </select>
                    <input type="hidden" name="barangay" id="barangay_name">
                </div>
                <div class="inputBox">
                    <span>Street Address:</span>
                    <input type="text" name="street_address" placeholder="Enter Street Address" required>
                </div>
                <div class="inputBox">
                    <span>House Number:</span>
                    <input type="text" name="house_number" placeholder="Enter House Number" required>
                </div>
                <div class="inputBox">
                    <span>Zip Code:</span>
                    <input type="text" name="zip_code" placeholder="Enter Zip Code" required>
                </div>
                <div class="inputBox">
                    <span>Country:</span>
                    <input type="text" name="country" placeholder="Enter Country" required>
                </div>
            </div>
        </div>
        <div>
            <input type="submit" name="add_address" value="Add Address" class="submit-btn">
            <a href="./billing_info.php"><input  name="cancel"  style="text-align:center; text-decoration: none;" value="Cancel" class="submit-btn"></a>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
$(document).ready(function() {
    // Load Regions
    $.ajax({
        url: '../user_area/get_regions.php',
        type: 'GET',
        success: function(data) {
            $('#region').append(data);
        }
    });

    // When a region is selected, load the corresponding provinces
    $('#region').change(function() {
        var region_name = $("#region option:selected").text(); // Get the region name

        // Set the region name in a hidden input
        $('input[name="region"]').val(region_name);

        var region_id = $(this).val(); // Get the region ID
        if (region_id) {
            $.ajax({
                url: '../user_area/get_provinces.php',
                type: 'GET',
                data: { region_id: region_id }, // Send region ID
                success: function(data) {
                    $('#province').removeAttr('disabled').html('<option value="">Select Province</option>' + data);
                    $('#municipality').attr('disabled', 'disabled').html('<option value="">Select Municipality</option>');
                    $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
                }
            });
        } else {
            $('#province').attr('disabled', 'disabled').html('<option value="">Select Province</option>');
            $('#municipality').attr('disabled', 'disabled').html('<option value="">Select Municipality</option>');
            $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
        }
    });

    // When a province is selected, load the corresponding municipalities
    $('#province').change(function() {
        var province_name = $("#province option:selected").text(); // Get the province name

        // Set the province name in a hidden input
        $('input[name="province"]').val(province_name);

        var province_id = $(this).val(); // Get the province ID
        if (province_id) {
            $.ajax({
                url: '../user_area/get_municipalities.php',
                type: 'GET',
                data: { province_id: province_id }, // Send province ID
                success: function(data) {
                    $('#municipality').removeAttr('disabled').html('<option value="">Select Municipality</option>' + data);
                    $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
                }
            });
        } else {
            $('#municipality').attr('disabled', 'disabled').html('<option value="">Select Municipality</option>');
            $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
        }
    });

    // When a municipality is selected, load the corresponding barangays
    $('#municipality').change(function() {
        var municipality_name = $("#municipality option:selected").text(); // Get the municipality name

        // Set the municipality name in a hidden input
        $('input[name="municipality"]').val(municipality_name);

        var municipality_id = $(this).val(); // Get the municipality ID
        if (municipality_id) {
            $.ajax({
                url: '../user_area/get_barangay.php',
                type: 'GET',
                data: { municipality_id: municipality_id }, // Send municipality ID
                success: function(data) {
                    $('#barangay').removeAttr('disabled').html('<option value="">Select Barangay</option>' + data);
                }
            });
        } else {
            $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
        }
    });

    // Handle the barangay selection
    $('#barangay').change(function() {
        var barangay_name = $("#barangay option:selected").text(); // Get the barangay name

        // Set the barangay name in a hidden input
        $('input[name="barangay"]').val(barangay_name);
    });
});

</script>

</body>
</html>
