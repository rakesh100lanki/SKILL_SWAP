<?php
session_start();
include '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conversation_id = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;

// Verify user has access to this conversation
$conv_query = mysqli_query($con, "
    SELECT c.*, r.requested_skill, u1.name as user1_name, u2.name as user2_name,
           u1.image as user1_image, u2.image as user2_image
    FROM conversations c
    JOIN requests r ON c.request_id = r.id
    JOIN users u1 ON c.user1_id = u1.id
    JOIN users u2 ON c.user2_id = u2.id
    WHERE c.id = $conversation_id AND (c.user1_id = $user_id OR c.user2_id = $user_id)
");

if (mysqli_num_rows($conv_query) === 0) {
    die("Conversation not found or access denied");
}

$conversation = mysqli_fetch_assoc($conv_query);
$other_user_id = ($conversation['user1_id'] == $user_id) ? $conversation['user2_id'] : $conversation['user1_id'];
$other_user_name = ($conversation['user1_id'] == $user_id) ? $conversation['user2_name'] : $conversation['user1_name'];
$other_user_image = ($conversation['user1_id'] == $user_id) ? $conversation['user2_image'] : $conversation['user1_image'];

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        $stmt = $con->prepare("INSERT INTO messages (conversation_id, sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("iiis", $conversation_id, $user_id, $other_user_id, $message);
        
        if ($stmt->execute()) {
            // Refresh to show the new message
            header("Location: chat.php?conversation_id=" . $conversation_id);
            exit();
        } else {
            $error = "Failed to send message: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Get messages
$messages_query = mysqli_query($con, "
    SELECT m.*, u.name as sender_name, u.image as sender_image
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.conversation_id = $conversation_id
    ORDER BY m.created_at ASC
");

// Mark messages as read
mysqli_query($con, "
    UPDATE messages SET is_read = 1 
    WHERE conversation_id = $conversation_id AND sender_id != $user_id AND is_read = 0
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <style>
        .chat-container {
            max-width: 800px;
            margin: 0 auto;
            height: 80vh;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            background: #f8f9fa;
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            background: #f8f9fa;
        }
        .message {
            margin-bottom: 1rem;
            max-width: 70%;
            padding: 0.75rem;
            border-radius: 15px;
        }
        .message.sent {
            margin-left: auto;
            background: #007bff;
            color: white;
            border-radius: 15px 15px 0 15px;
        }
        .message.received {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 15px 15px 15px 0;
        }
        .message-time {
            font-size: 0.75rem;
            opacity: 0.7;
            margin-top: 0.25rem;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .chat-input {
            background: white;
            border-top: 1px solid #dee2e6;
            padding: 1rem;
        }
    </style>
    
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <?php include 'includes/header.php'; ?>
            <!-- Main Content -->
            <div class="container-fluid p-4">
                <div class="chat-container">
                    <!-- Chat Header -->
                    <div class="chat-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <?php if (!empty($other_user_image)): ?>
                                    <img src="images/profiles/<?php echo htmlspecialchars($other_user_image); ?>" 
                                         alt="<?php echo htmlspecialchars($other_user_name); ?>" 
                                         class="user-avatar me-3">
                                <?php else: ?>
                                    <div class="user-avatar bg-secondary d-flex align-items-center justify-content-center me-3">
                                        <i class="bi bi-person text-white"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h5 class="mb-0"><?php echo htmlspecialchars($other_user_name); ?></h5>
                                    <small class="text-muted">Skill: <?php echo htmlspecialchars($conversation['requested_skill']); ?></small>
                                </div>
                            </div>
                            <!-- Delete Chat Button -->
                            <button class="btn btn-outline-danger" id="deleteChatBtn" data-bs-toggle="modal" data-bs-target="#deleteChatModal">
                                <i class="bi bi-trash"></i> 
                            </button>
                                <a href="dashboard.php?tab=active" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back
                                </a>
                            </div>
                    </div>

                    <!-- Messages -->
                    <div class="messages-container" id="messagesContainer">
                        <?php 
                        if (mysqli_num_rows($messages_query) > 0) {
                            while($msg = mysqli_fetch_assoc($messages_query)): 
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
                            endwhile;
                        } else {
                            echo '<div class="text-center text-muted py-4">No messages yet. Start the conversation!</div>';
                        }
                        ?>
                    </div>

                    <!-- Message Input -->
                    <div class="chat-input">
                        <form method="POST" class="d-flex">
                            <input type="hidden" name="conversation_id" value="<?php echo $conversation_id; ?>">
                            <input type="text" name="message" class="form-control me-2" placeholder="Type your message..." required autocomplete="off">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Send
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Delete Chat Confirmation Modal -->
<div class="modal fade" id="deleteChatModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Delete Chat
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this chat?</p>
                <p class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i>
                    This action cannot be undone. All messages will be permanently deleted.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteChat">
                    <i class="bi bi-trash me-1"></i>Delete Chat
                </button>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        
        // Auto-scroll to bottom
        function scrollToBottom() {
            const container = document.getElementById('messagesContainer');
            container.scrollTop = container.scrollHeight;
        }
        
        // Scroll to bottom on load
        document.addEventListener('DOMContentLoaded', function() {
            scrollToBottom();
        });
        
        // Auto-refresh messages every 5 seconds
        setInterval(function() {
            fetch('get_messages.php?conversation_id=<?php echo $conversation_id; ?>')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('messagesContainer').innerHTML = html;
                    scrollToBottom();
                });
        }, 5000);
    </script>
    <script>
    // Delete chat functionality
    document.getElementById('confirmDeleteChat').addEventListener('click', function() {
        const conversationId = <?php echo $conversation_id; ?>;
        
        if (!confirm('Are you absolutely sure? This will permanently delete this chat!')) {
            return;
        }
        
        fetch('delete_chat.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'conversation_id=' + conversationId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Chat deleted successfully!');
                window.location.href = 'dashboard.php?tab=active';
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Network error. Please try again.');
        });
    });

    let hasUnsavedChanges = false;

    document.getElementById('messageForm').addEventListener('input', function() {
        hasUnsavedChanges = this.message.value.trim() !== '';
    });

    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = 'You have unsent messages. Are you sure you want to leave?';
        }
    });
    </script>
</body>
</html>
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