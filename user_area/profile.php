<?php
// Start the session at the very beginning of the script
session_start();

// Include the database connection file
include '../db_connection.php';
include 'update_profile.php';
// Check if user_id is set in the session
if (!isset($_SESSION['user_id'])) {
    die('No user ID found in session. Please log in again.');
}

// Assign the session user_id to a variable
$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT fname, lname, email_address, user_image FROM user_table WHERE user_id=?";
$stmt = $conn->prepare($sql);

// Check if the statement preparation was successful
if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if any user data was retrieved
if ($result->num_rows === 0) {
    die('No user found with the provided user ID.');
}

$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f7fc;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
            max-width: 600px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .profile-info {
            text-align: center;
        }
        .profile-info img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .profile-info p {
            margin: 0;
            font-size: 18px;
            color: #555;
        }
        .profile-info p strong {
            color: #333;
        }
        .form-group label {
            font-weight: bold;
        }
        .btn {
            width: 100%;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    
<div class="container">
    <h2>User Profile</h2>
    <div class="profile-info" id="profile-display">
        <!-- Corrected the image path -->
        <img src="../login/user_images/<?php echo htmlspecialchars($user['user_image']); ?>" alt="Profile Image">
        <p><strong>First Name:</strong> <span id="display-first-name"><?php echo htmlspecialchars($user['fname']); ?></span></p>
        <p><strong>Last Name:</strong> <span id="display-last-name"><?php echo htmlspecialchars($user['lname']); ?></span></p>
        <p><strong>Email:</strong> <span id="display-email"><?php echo htmlspecialchars($user['email_address']); ?></span></p>
        <div class="form-group">
            <label for="fname">First Name:</label>
            <input type="text" value="<?php echo htmlspecialchars($user['fname']); ?>" disabled style="background-color:blue;">
        </div>
        <button class="btn btn-primary edit-btn" id="edit-profile-btn">Edit Profile</button>
    </div>

    <form id="profile-edit-form" style="display: none;" method="POST" action="update_profile.php" enctype="multipart/form-data">
        <div class="text-center mb-3">
            <img src="../login/user_images/<?php echo htmlspecialchars($user['user_image']); ?>" alt="Profile Image" class="profile-img w-100 rounded">
        </div>
        <div class="form-group">
            <label for="first_name">First Name:</label>
            <input type="text" class="form-control" id="first_name" name="fname" value="<?php echo htmlspecialchars($user['fname']); ?>">
        </div>
        <div class="form-group">
            <label for="last_name">Last Name:</label>
            <input type="text" class="form-control" id="last_name" name="lname" value="<?php echo htmlspecialchars($user['lname']); ?>">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email_address" value="<?php echo htmlspecialchars($user['email_address']); ?>">
        </div>
        <div class="form-group">
            <label for="profile_image">Update Profile Image:</label>
            <input type="file" class="form-control" id="profile_image" name="profile_image">
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary save-btn">Save</button>
            <button type="button" class="btn btn-secondary cancel-btn" id="cancel-edit-btn">Cancel</button>
        </div>
    </form>
</div>

<script>
    const editProfileBtn = document.getElementById('edit-profile-btn');
    const profileDisplay = document.getElementById('profile-display');
    const profileEditForm = document.getElementById('profile-edit-form');
    const cancelEditBtn = document.getElementById('cancel-edit-btn');

    // Show the edit form and hide the profile display
    editProfileBtn.addEventListener('click', () => {
        profileDisplay.style.display = 'none';
        profileEditForm.style.display = 'block';
    });

    // Cancel the edit and revert back to profile display
    cancelEditBtn.addEventListener('click', () => {
        profileDisplay.style.display = 'block';
        profileEditForm.style.display = 'none';
    });
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
