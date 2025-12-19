<?php
include '../Database/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reporter_by = $_SESSION['user_id'];
    $reported_user = intval($_POST['reported_user']);
    $reason = mysqli_real_escape_string($con, $_POST['reason']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    mysqli_query($con, "INSERT INTO reports (reported_by, reported_user, reason, description, created_at) 
                        VALUES ('$reporter_by', '$reported_user', '$reason', '$description', NOW())");

    header("Location: request.php?msg=Report+submitted+successfully");
    exit();
}
?>
