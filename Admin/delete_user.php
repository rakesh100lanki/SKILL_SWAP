<?php
session_start();
include_once '../Database/db.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id = '$user_id'";

    if (mysqli_query($con, $sql)) {
        header("Location:manage_user.php");
        exit();
    } else {
        header("Location: manage_user.php");
    }
} else {
    header("Location:manage_user.php");
    exit();
}
?>
