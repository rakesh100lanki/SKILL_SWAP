<?php
session_start();
include '../Database/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['conversation_id']) || !isset($_POST['message'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = intval($_POST['conversation_id']);
$message = trim($_POST['message']);

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
    exit();
}

// Verify user has access to conversation
$verify_query = mysqli_query($con, "
    SELECT id FROM conversations 
    WHERE id = $conversation_id AND (user1_id = $user_id OR user2_id = $user_id)
");

if (mysqli_num_rows($verify_query) === 0) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

// Insert message
$stmt = $con->prepare("INSERT INTO messages (conversation_id, sender_id, message, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $conversation_id, $user_id, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Message sent']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send message']);
}

$stmt->close();
?>