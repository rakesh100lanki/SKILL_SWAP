<?php
include_once '../Database/db.php';
session_start();

// Only admin should be able to do this (optional check)
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    $update = mysqli_query($con, "UPDATE users SET status = 'deleted' WHERE id = '$user_id'");

    if ($update) {
        header("Location: manage_user.php?msg=User+marked+as+deleted");
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
} else {
    header("Location: manage_user.php?msg=Invalid+User+ID");
    exit();
}
?>
