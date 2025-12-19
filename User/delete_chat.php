<?php
session_start();
include '../Database/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = isset($_POST['conversation_id']) ? intval($_POST['conversation_id']) : 0;

if ($conversation_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid conversation']);
    exit();
}

// Verify user has access to this conversation
$verify_query = mysqli_query($con, "
    SELECT id FROM conversations 
    WHERE id = $conversation_id AND (user1_id = $user_id OR user2_id = $user_id)
");

if (mysqli_num_rows($verify_query) === 0) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

// Option 1: Soft delete (mark as inactive) - RECOMMENDED
$soft_delete = mysqli_query($con, "
    UPDATE conversations SET status = 'closed' WHERE id = $conversation_id
");

// Option 2: Hard delete (remove all messages and conversation)
// $delete_messages = mysqli_query($con, "DELETE FROM messages WHERE conversation_id = $conversation_id");
// $delete_conversation = mysqli_query($con, "DELETE FROM conversations WHERE id = $conversation_id");

if ($soft_delete) {
    echo json_encode(['success' => true, 'message' => 'Chat deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete chat']);
}
?>