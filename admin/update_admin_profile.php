<?php 
include '../db_connection.php';
session_start();


if (isset($_SESSION['admin_id'])) {
    $user_id = $_SESSION['admin_id'];  // Set user_id if admin is logged in
} elseif (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];   // Set user_id if a regular user is logged in
} else {
    die('No session found. Please log in.');
}

echo "User ID: " . $user_id;
 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['admin_id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email_address = $_POST['email_address'];
    $phone_number = $_POST['phone_number'];
    $username = $_POST['username'];

    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['profile_image'];
        $image_name = basename($image['name']);
        $target_dir = "../login/user_images/";
        $target_file = $target_dir . $image_name;

        // Validate and move uploaded image
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (move_uploaded_file($image['tmp_name'], $target_file)) {
            // Image upload success, update the user record
            $sql = "UPDATE user_table SET fname=?, lname=?, username=?, email_address=?, phone_number=?, user_image=? WHERE user_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssi", $fname, $lname, $username, $email_address, $phone_number, $image_name, $user_id);
        } else {
            echo "Error uploading the image.";
        }
    } else {
        // If no new image was uploaded, update the other details only
        $sql = "UPDATE user_table SET fname=?, lname=?, username=?, email_address=?, phone_number=? WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $fname, $lname, $username, $email_address, $phone_number, $user_id);
    }

    // Execute the query
    if ($stmt->execute()) {
        echo "Profile updated successfully!";
    } else {
        echo "Error updating profile: " . $stmt->error;
    }

    // Get the address details
    $house_number = $_POST['house_number'] ?? '';
    $street = $_POST['street'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    $city = $_POST['municipality'] ?? '';
    $province = $_POST['province'] ?? '';
    $zip_code = $_POST['zip_code'] ?? '';
    $region = $_POST['region'] ?? '';
    $country = $_POST['country'] ?? '';
    $query = "
    SELECT 
        regions.name AS region_name, 
        provinces.name AS province_name, 
        municipalities.name AS municipality_name, 
        barangays.name AS barangay_name
    FROM regions
    INNER JOIN provinces ON regions.id = provinces.region_id
    INNER JOIN municipalities ON provinces.id = municipalities.province_id
    INNER JOIN barangays ON municipalities.id = barangays.municipality_id
    WHERE 
        regions.id = $region AND 
        provinces.id = $province  AND           
        municipalities.id = $city AND 
        barangays.id = $barangay
";
    
    // Check if an address already exists for this user
    $sql = "SELECT address_id FROM addresses_table WHERE user_id = ? AND is_default = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update the existing address
        $sql = "UPDATE addresses_table SET house_number=?, street=?, barangay=?, city=?, province=?, zip_code=?, region=?, country=? WHERE user_id=? AND is_default=1";
    } else {
        // Insert a new address
        $sql = "INSERT INTO addresses_table (house_number, street, barangay, city, province, zip_code, region, country, user_id, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    }
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("ssssssssi", $house_number, $street, $barangay, $city, $province, $zip_code, $region, $country, $user_id);
    if (!$stmt->execute()) {
        die('Execute failed: ' . $stmt->error);
    }

    $stmt->close();

    // Redirect back to the profile page or show a success message
    header("Location: admin_profile.php");
    exit();
} else {
    die('Invalid request method.');
}

?>
