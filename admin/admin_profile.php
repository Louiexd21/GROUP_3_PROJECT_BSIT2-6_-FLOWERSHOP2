<?php 
include '../db_connection.php';
session_start();

// Determine the role and set the user ID
if (isset($_SESSION['admin_id'])) {
    $user_id = $_SESSION['admin_id'];
} elseif (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    die('No session found. Please log in.');
}

$sql = "SELECT fname, lname, username, email_address, phone_number, user_image FROM user_table WHERE user_id=?";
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

// Fetch user's default address
$sql = "
    SELECT house_number, street, barangay, city, province, zip_code, region, country 
    FROM addresses_table
    WHERE user_id = ? AND is_default = 1
";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$address_result = $stmt->get_result();

$address = $address_result->num_rows > 0 ? $address_result->fetch_assoc() : null;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../user_area/user_dashboard.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="../user_area/user_dashboard1.css">
    <link rel="stylesheet" href="../bootstrap.min.css">
</head>
<body>
    <?php include 'partials/top.php';?>
    <div class="container mt-5">
        <h2 class="text-center">Admin Profile</h2>
        <div class="row d-flex">
            <!-- Profile Image -->  
            <div class="col-lg-3 text-center m-auto">
                <form action="">
                    <img src="../login/user_images/<?php echo htmlspecialchars($user['user_image']);?>" alt="Profile Image" class="rounded-circle shadow" width="200px" height="200px">
                </form>
                <h4 class="pt-3 text-uppercase"><strong><?php echo htmlspecialchars($user['fname']); ?></strong> <strong><?php echo htmlspecialchars($user['lname']); ?></strong></h4>
            </div>
            <div class="container" id="profile-display">
                <div class="row">
                    <!-- Display the user details here -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="f_name">First Name:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['fname']); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="l_name">Last Name:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['lname']); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="l_name">Username:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone_number">Phone Number:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['phone_number']); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['email_address']); ?>" readonly>
                        </div>
                    </div>

                    <!-- Display Address Info -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="region">Region:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['region'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="postal_code">Postal Code:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['zip_code'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="province">Province:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['province'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="city">City/Municipality:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['city'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="brgy">Barangay:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['barangay'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="street">Street:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['street'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="house_number">House Number:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['house_number'] ?? ''); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="country">Country:</label><br>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($address['country'] ?? ''); ?>" readonly>
                        </div>
                    </div>

                    <div class="col-md-4 d-flex justify-content-center">
                        <button class="btn btn-primary edit-btn" id="edit-profile-btn" style="margin-top: 32px;">Edit Details</button>
                    </div>
                </div>
            </div>
            <form id="profile-edit-form" style="display: none;" method="POST" class="col-lg-9" action="./update_admin_profile.php" enctype="multipart/form-data">
                    <div class="container">
                        <div class="row">
                            <!-- Existing Fields -->
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="profile_image">Profile Image</label>
                                    <input type="file" class="form-control" id="profile_image" name="profile_image">
                                </div>
                             </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name:</label>
                                    <input type="text" class="form-control" autocomplete="off" id="first_name" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name:</label>
                                    <input type="text" class="form-control" id="last_name" name="lname"  autocomplete="off" value="<?php echo htmlspecialchars($user['lname']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email_address">Email</label>
                                    <input type="text" class="form-control" id="email_address" autocomplete="off" name="email_address" value="<?php echo htmlspecialchars($user['email_address']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone_number">Phone Number:</label>
                                    <input type="text" class="form-control" id="phone_number" autocomplete="off" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Username:</label>
                                    <input type="text" class="form-control" id="username" autocomplete="off" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
                                </div>
                            </div>
                            <!-- Address Fields -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="region">Region:</label>
                                    <select name="region_id" id="region" class="form-control">
                                        <option value="">Select Region</option>
                                    </select>
                                    <input type="hidden" name="region_name" id="region_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="province">Province:</label>
                                    <select name="province_id" id="province" class="form-control">
                                        <option value="">Select Province</option>
                                    </select>
                                    <!-- <input type="hidden" name="province_name" id="province_name"> -->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="zip_code">Postal Code:</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $address['zip_code'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="municipality">Municipality:</label>
                                    <select name="municipality_id" id="municipality" class="form-control">
                                        <option value="">Select Municipality</option>
                                          <!-- Municipalities will be populated here -->
                                    </select>
                                    <!-- <input type="hidden" name="municipality_name" id="municipality_name"> -->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="barangay">Barangay:</label> 
                                    <select name="barangay_id" id="barangay"  class="form-control">
                                        <option value="">Select Barangay</option>
                                        <!-- Barangays will be populated here -->
                                    </select>
                                    <input type="hidden" name="barangay_name" id="barangay_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="zip_code">Zip Code:</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $address['zip_code'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="street">Street:</label>
                                    <input type="text" class="form-control" id="street" name="street" value="<?php echo $address['street'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="house_number">House Number:</label>
                                    <input type="text" class="form-control" id="house_number" name="house_number" value="<?php echo $address['house_number'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="country">Country:</label>
                                    <input type="text" class="form-control" id="country" name="country" value="<?php echo $address['country'] ?? ''; ?>">
                                </div>
                            </div>
                            <input type="hidden" name="region">
                            <input type="hidden" name="province">
                            <input type="hidden" name="municipality">
                            <input type="hidden" name="barangay">
                            <div class="d-flex justify-content-between mt-5">
                                <button type="submit" class="btn btn-primary save-btn">Save</button>
                                <button type="button" class="btn btn-secondary cancel-btn" id="cancel-edit-btn">Cancel</button>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>
</body>
<script src="../bootstrap.bundle.js"></script>
<script>
    document.getElementById('edit-profile-btn').addEventListener('click', function() {
        document.getElementById('profile-display').style.display = 'none';
        document.getElementById('profile-edit-form').style.display = 'block'; 
    });

    document.getElementById('cancel-edit-btn').addEventListener('click', function() {
        document.getElementById('profile-edit-form').style.display = 'none';
        document.getElementById('profile-display').style.display = 'block';
    });

    document.getElementById('edit-details-btn').addEventListener('click', function() {
        document.getElementById('profile-view').style.display = 'none';
        document.getElementById('profile-edit-form').style.display = 'block';
    });
</script>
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
</html>
