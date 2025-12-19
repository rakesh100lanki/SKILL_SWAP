<?php
include_once '../Database/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $user_id = intval($_GET['id']);
    $status = $_GET['status'];

    // Only allow specific statuses
    if (in_array($status, ['active', 'blocked', 'deleted'])) {
        $query = "UPDATE users SET status='$status' WHERE id='$user_id'";
        if (mysqli_query($con, $query)) {
            header("Location: manage_user.php?msg=Status updated successfully");
            exit();
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "Invalid status.";
    }
} else {
    echo "Invalid request.";
}
?>
