<?php
session_start();
include_once '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in.']);
    exit();
}

$sender_id = $_SESSION['user_id'];
$receiver_id = mysqli_real_escape_string($con, $_POST['receiver_id'] ?? '');
$skill_wanted = mysqli_real_escape_string($con, $_POST['skill_wanted'] ?? '');
$skill_offered = mysqli_real_escape_string($con, $_POST['skill_offered'] ?? '');
$request_message = mysqli_real_escape_string($con, $_POST['request_message'] ?? '');
$preferred_time = mysqli_real_escape_string($con, $_POST['preferred_time'] ?? '');

// 1. Save in requests table
$insert_request = "INSERT INTO requests (sender_id, receiver_id, skill_wanted, skill_offered, message, preferred_time, status)
                   VALUES ('$sender_id', '$receiver_id', '$skill_wanted', '$skill_offered', '$request_message', '$preferred_time', 'pending')";
if (!mysqli_query($con, $insert_request)) {
    echo json_encode(['success' => false, 'error' => 'Error saving request: ' . mysqli_error($con)]);
    exit();
}

// 2. Also insert into messages table (for chat)
if (!empty($request_message)) {
    $insert_message = "INSERT INTO messages (sender_id, receiver_id, message_text)
                       VALUES ('$sender_id', '$receiver_id', '$request_message')";
    mysqli_query($con, $insert_message);
}

echo json_encode(['success' => true, 'message' => 'Request sent successfully.']);
exit();
?>
