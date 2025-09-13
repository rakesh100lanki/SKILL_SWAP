<?php
session_start();
include_once '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Sanitize input
$fullName = mysqli_real_escape_string($con, $_POST['name']);
$email    = mysqli_real_escape_string($con, $_POST['email']);
$bio      = mysqli_real_escape_string($con, $_POST['bio']);
$skills   = mysqli_real_escape_string($con, $_POST['skills']);

// ✅ Handle profile image upload
$image_name = null;
if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = "images/profiles/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $image_name = time() . "_" . basename($_FILES['profileImage']['name']);
    $target_path = $upload_dir . $image_name;

    if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $target_path)) {
        // Update with new image
        mysqli_query($con, "UPDATE users SET image = '$image_name' WHERE id = '$user_id'");
    }
}

// ✅ Update user details
$update_query = "
    UPDATE users 
    SET name = '$fullName', email = '$email', bio = '$bio', skills = '$skills'
    WHERE id = '$user_id'
";

if (mysqli_query($con, $update_query)) {
    echo "<script>alert('Profile updated successfully!'); window.location.href='myprofile.php';</script>";
} else {
    echo "<script>alert('Error updating profile: " . mysqli_error($con) . "'); window.location.href='myprofile.php';</script>";
}
?>
