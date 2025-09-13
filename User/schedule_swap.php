<?php
session_start();
include_once '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['accept'])) {
    $request_id = $_POST['request_id'];
    $scheduled_date = $_POST['scheduled_date'];
    $meeting_link = $_POST['meeting_link'];

    // update request
    mysqli_query($con, "
        UPDATE requests 
        SET status='active', scheduled_date='$scheduled_date', meeting_link='$meeting_link' 
        WHERE id='$request_id'
    ");

    // notify sender
    $req = mysqli_fetch_assoc(mysqli_query($con, "SELECT sender_id FROM requests WHERE id='$request_id'"));
    $receiver_id = $req['sender_id'];
    $message = "Your request has been accepted and scheduled by {$_SESSION['username']}";
    mysqli_query($con, "INSERT INTO notifications (user_id, message, created_at, is_read) VALUES ('$receiver_id', '$message', NOW(), 0)");

    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['reject'])) {
    $request_id = $_POST['request_id'];

    mysqli_query($con, "UPDATE requests SET status='rejected' WHERE id='$request_id'");

    // notify sender
    $req = mysqli_fetch_assoc(mysqli_query($con, "SELECT sender_id FROM requests WHERE id='$request_id'"));
    $receiver_id = $req['sender_id'];
    $message = "Your request was rejected by {$_SESSION['username']}";
    mysqli_query($con, "INSERT INTO notifications (user_id, message, created_at, is_read) VALUES ('$receiver_id', '$message', NOW(), 0)");

    header("Location: dashboard.php");
    exit;
}
?>
