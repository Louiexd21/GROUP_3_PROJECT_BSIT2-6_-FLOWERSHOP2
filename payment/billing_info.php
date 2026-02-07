<?php 
session_start();

// Database connection
include('../db_connection.php');
include '../navigation_bar.php';;
$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT fname, lname, email_address, phone_number FROM user_table WHERE user_id=?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows === 0) {
    die('No user found with the provided user ID.');
}

$user = $user_result->fetch_assoc();
$stmt->close();

// Fetch addresses
$sql = "SELECT * FROM addresses_table WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$addresses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Address</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{
  --lg-font: 'Kaisei Tokumin', serif;
  --sm-font: 'Poppins', sans-serif;
  --pink: #e5345b;
}

    body{
        /* background-color: #ffe6f2; */
        font-family: var(--sm-font);
        background-image: url(pink.jpg);
        display: flex;
        min-height: 100vh;
    }

    .container{
    display: flex;
    justify-content: center;
    align-items: center;
    padding:25px;
    backdrop-filter: blur(3px);
    }
    .container .title{
        font-size: 35px;
    }

    .container .row{
    background-color: #ffeef3;
    border-radius: 30px;
    padding:40px 5px 40px 5px;
    box-shadow: 2px 10px 8px 8px rgba(0, 0, 0, 0.3); 
    display: flex;
    flex-wrap: wrap;
    }

    .form-control{
        border: solid 1px #e5345b;
        border-radius: 15px
    }

    .form-label{
        font-size: 18px;
        font-weight: bold;
    }

    .form-control{
        font-size: 16px;
    }

    /* Buttons */
  
        .btn:not(.nav-btns button){
    background-color: #fff;
    color: rgb(85, 85, 85);
    padding: 10px 28px;
    border-radius: 15px;
    border: 1px solid rgb(85, 85, 85);
    margin-top: 20px;
    border-color:  black;
    }

    .btn:not(.nav-btns button):hover{
        background-color: var(--pink);
        /* color: #fff; */
        border-color: var(--pink);
        color: #fff;
    }
    .btn i{
    font-size: 25px;
    }

    .btn-primary:hover {
     background-color: #ff69b4;
     border-color: #ff85a2;
     color: #fff;
    }

    /* text color */
    .text-primary{
        color: var(--pink)!important;
    }

    /* navbar */
    .navbar{
        -webkit-box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
                box-shadow: 0 3px 7px 1px rgba(0, 0, 0, 0.1);
        background: linear-gradient( 90deg, cyan, pink);
    }
    .navbar-brand img{
        width: 90px;
    }
    .nav-link:hover{
        color: var(--pink)!important;
    }
    .nav-item{
        border-bottom: 0.5px solid rgba(0, 0, 0, 0.05);
    }
    .nav-item a{
    font-size: 20px;
    }
    .fa:hover{
        color: var(--pink);
    }
    select{
        border-radius: 50px;
    }
    </style>
</head>
<body>
<div class="container mt-5">
    <form method="post" class="form-sauna" action="./payment.php">

        <div class="cotainer">
            <div class="row  mt-5 col-8 m-auto">
            <h3 class="title text-center">Billing Address</h3>

            <?php if (!empty($addresses)): ?>
            <div class="mb-3">
                <label for="address_id" class="form-label">Select Address</label>
                <div class="input-group">
                    <select name="address_id" id="address_id" class="form-select" onchange="updateAddressFields()">
                        <?php 
                        $counter = 1; // Initialize a counter
                        foreach ($addresses as $address): ?>
                            <option value="<?php echo $address['address_id']; ?>" <?php echo $address['is_default'] ? 'selected' : ''; ?>>
                                Address Number: <?php echo $counter; ?>
                            </option>
                        <?php 
                        $counter++; // Increment the counter after each iteration
                        endforeach; 
                        ?>
                    </select>
                    <button class="btn btn-danger" id="delete-address-btn" onclick="deleteAddress()">X</button>
                </div>
            </div>
        <?php else: ?>
    <div class="alert alert-warning col-8 m-auto" role="alert">
        No addresses found. Please add an address.
    </div>
<?php endif; ?>
                <div class="mb-3 col-6">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="full_name" value="<?php echo htmlspecialchars($user['fname']) . ' ' . htmlspecialchars($user['lname']); ?>" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user['email_address']); ?>" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="phone_number" class="form-label">Phone Number:</label>
                    <input type="number" class="form-control" id="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="region" class="form-label">Region:</label>
                    <input type="text" class="form-control" id="region" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="province" class="form-label">Province:</label>
                    <input type="text" class="form-control" id="province" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="city" class="form-label">City/Municipality</label>
                    <input type="text" class="form-control" id="city" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="barangay" class="form-label">Barangay</label>
                    <input type="text" class="form-control" id="barangay" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="street_address" class="form-label">Street Address</label>
                    <input type="text" class="form-control" id="street_address" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="house_number" class="form-label">House Number</label>
                    <input type="text" class="form-control" id="house_number" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="zip_code" class="form-label">Zip Code</label>
                    <input type="text" class="form-control" id="zip_code" readonly>
                </div>
                <div class="mb-3 col-6">
                    <label for="country" class="form-label">Country</label>
                    <input type="text" class="form-control" id="country" readonly>
                </div>
                <a href="add_billing_info.php" class="btn btn-primary mx-5 col-5">Add New Address</a>
                <input type="submit" value="Proceed to Payment" class="btn btn-success col-5">
            </div>

            </form>
        </div>
</div>

<script>
function updateAddressFields() {
    const addresses = <?php echo json_encode($addresses); ?>;
    const selectedAddress = document.getElementById('address_id').value;
    const address = addresses.find(addr => addr.address_id == selectedAddress);

    document.getElementById('house_number').value = address ? address.house_number : '';
    document.getElementById('region').value = address ? address.region : '';
    document.getElementById('street_address').value = address ? address.street : '';
    document.getElementById('barangay').value = address ? address.barangay : '';
    document.getElementById('city').value = address ? address.city : '';
    document.getElementById('province').value = address ? address.province : '';
    document.getElementById('zip_code').value = address ? address.zip_code : '';
    document.getElementById('country').value = address ? address.country : '';
}

window.onload = updateAddressFields;
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Load Regions
            $.ajax({
                url: 'get_regions.php',
                type: 'GET',
                success: function(data) {
                    $('#region').append(data);
                }
            });

            // When a region is selected, load the corresponding provinces
            $('#region').change(function() {
                var region_id = $(this).val();
                if (region_id) {
                    $.ajax({
                        url: 'get_provinces.php',
                        type: 'GET',
                        data: { region_id: region_id },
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
                var province_id = $(this).val();
                if (province_id) {
                    $.ajax({
                        url: 'get_municipalities.php',
                        type: 'GET',
                        data: { province_id: province_id },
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
                var municipality_id = $(this).val();
                if (municipality_id) {
                    $.ajax({
                        url: 'get_barangay.php',
                        type: 'GET',
                        data: { municipality_id: municipality_id },
                        success: function(data) {
                            $('#barangay').removeAttr('disabled').html('<option value="">Select Barangay</option>' + data);
                        }
                    });
                } else {
                    $('#barangay').attr('disabled', 'disabled').html('<option value="">Select Barangay</option>');
                }
            });
        });

        // Delete Address
        function deleteAddress() {
    const selectedAddressId = document.getElementById('address_id').value;

    if (confirm('Are you sure you want to delete this address?')) {
        $.ajax({
            url: './delete_address.php',
            type: 'POST',
            data: { address_id: selectedAddressId },
            success: function(response) {
                if (response.success) {
                    alert('Address deleted successfully.');
                    location.reload(); // Refresh the page to update the address list
                } else {
                    alert('Failed to delete the address. Please try again.');
                }
            },
            error: function() {
                alert('An error occurred while deleting the address.');
            }
        });
    }
}

    </script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
