<?php
include_once '../Database/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['count' => 0, 'latest' => null]);
    exit;
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($con, "
    SELECT COUNT(*) as total 
    FROM notifications 
    WHERE user_id = '$user_id' AND is_read = 0
");

$row = mysqli_fetch_assoc($result);
$count = $row['total'];

// latest unread notification
$latest = null;
$latest_query = mysqli_query($con, "
    SELECT message 
    FROM notifications 
    WHERE user_id = '$user_id' AND is_read = 0
    ORDER BY created_at DESC LIMIT 1
");
if ($latest_query && mysqli_num_rows($latest_query) > 0) {
    $latest = mysqli_fetch_assoc($latest_query)['message'];
}

echo json_encode(['count' => $count, 'latest' => $latest]);
?>
