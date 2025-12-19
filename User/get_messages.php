<?php
session_start();
include '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;

// Verify access
$verify_query = mysqli_query($con, "
    SELECT id FROM conversations 
    WHERE id = $conversation_id AND (user1_id = $user_id OR user2_id = $user_id)
");

if (mysqli_num_rows($verify_query) === 0) {
    exit();
}

// Get messages
$messages_query = mysqli_query($con, "
    SELECT m.*, u.name as sender_name, u.image as sender_image
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.conversation_id = $conversation_id
    ORDER BY m.created_at ASC
");

if (mysqli_num_rows($messages_query) > 0) {
    while($msg = mysqli_fetch_assoc($messages_query)) {
        $is_sent = $msg['sender_id'] == $user_id;
        ?>
        <div class="message <?php echo $is_sent ? 'sent' : 'received'; ?>">
            <?php if (!$is_sent): ?>
                <div class="d-flex align-items-center mb-1">
                    <?php if (!empty($msg['sender_image'])): ?>
                        <img src="images/profiles/<?php echo htmlspecialchars($msg['sender_image']); ?>" 
                             alt="<?php echo htmlspecialchars($msg['sender_name']); ?>" 
                             class="user-avatar me-2" width="30" height="30">
                    <?php endif; ?>
                    <small class="fw-bold"><?php echo htmlspecialchars($msg['sender_name']); ?></small>
                </div>
            <?php endif; ?>
            
            <div class="message-text"><?php echo htmlspecialchars($msg['message']); ?></div>
            <div class="message-time text-end">
                <?php echo date('M j, g:i A', strtotime($msg['created_at'])); ?>
                <?php if($is_sent && $msg['is_read']): ?>
                    <i class="bi bi-check-all text-primary ms-1"></i>
                <?php elseif($is_sent): ?>
                    <i class="bi bi-check text-muted ms-1"></i>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="text-center text-muted py-4">No messages yet. Start the conversation!</div>';
}
?>
<?php
// Mark messages as read
$mark_read_query = mysqli_query($con, "
    UPDATE messages 
    SET is_read = 1 
    WHERE conversation_id = $conversation_id AND sender_id != $user_id AND is_read = 0
");
if (!$mark_read_query) {
    die("Failed to mark messages as read: " . mysqli_error($con));
}
// Get count of active chats for badge
$active_chats_query = mysqli_query($con, "
    SELECT COUNT(*) as active_count 
    FROM conversations 
    WHERE (user1_id = $user_id OR user2_id = $user_id) 
      AND id IN (SELECT DISTINCT conversation_id FROM requests WHERE status = 'active')
");
$active_chats_count = 0;
if ($active_chats_query && mysqli_num_rows($active_chats_query) > 0) {
    $count_row = mysqli_fetch_assoc($active_chats_query);
    $active_chats_count = $count_row['active_count'];
} else {
    die("Failed to get active chats count: " . mysqli_error($con));
}
?>