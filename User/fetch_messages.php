<?php
session_start();
include_once '../Database/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in.']);
    exit();
}

$logged_in_user_id = (int)$_SESSION['user_id'];

if (!isset($_GET['participant_id']) || !is_numeric($_GET['participant_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid participant ID.']);
    exit();
}

$participant_id = (int)$_GET['participant_id'];
$last_count = isset($_GET['last_count']) && is_numeric($_GET['last_count']) ? (int)$_GET['last_count'] : 0;

$messages_to_send = [];

$messages_query = mysqli_query($con, "
    SELECT id, sender_id, receiver_id, message_text, timestamp
    FROM messages
    WHERE (sender_id = $logged_in_user_id AND receiver_id = $participant_id)
       OR (sender_id = $participant_id AND receiver_id = $logged_in_user_id)
    ORDER BY timestamp ASC
");

if ($messages_query) {
    $all_messages = [];
    while ($row = mysqli_fetch_assoc($messages_query)) {
        $all_messages[] = $row;
    }

    // Mark unread messages as read
    mysqli_query($con, "
        UPDATE messages
        SET is_read = TRUE
        WHERE sender_id = $participant_id 
          AND receiver_id = $logged_in_user_id 
          AND is_read = FALSE
    ");

    $new_messages = array_slice($all_messages, $last_count);

    foreach ($new_messages as $message) {
        $messages_to_send[] = [
            'id' => $message['id'],
            'sender_id' => $message['sender_id'],
            'receiver_id' => $message['receiver_id'],
            'message_text' => htmlspecialchars($message['message_text']),
            'timestamp' => $message['timestamp'],
            'is_sender' => ($message['sender_id'] == $logged_in_user_id)
        ];
    }

    echo json_encode(['success' => true, 'messages' => $messages_to_send]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
exit();
?>
