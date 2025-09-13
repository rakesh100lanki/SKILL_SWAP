<?php
session_start();
include_once '../Database/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$logged_in_user_id = (int)$_SESSION['user_id'];

// Fetch conversations (last message, unread count, etc.)
$conversations_query = mysqli_query($con, "
    SELECT DISTINCT
        CASE
            WHEN m.sender_id = $logged_in_user_id THEN m.receiver_id
            ELSE m.sender_id
        END AS participant_id,
        u.name AS participant_name,
        u.image AS participant_image,
        (
            SELECT message_text 
            FROM messages 
            WHERE (sender_id = u.id AND receiver_id = $logged_in_user_id) 
               OR (sender_id = $logged_in_user_id AND receiver_id = u.id) 
            ORDER BY timestamp DESC LIMIT 1
        ) AS last_message,
        (
            SELECT timestamp 
            FROM messages 
            WHERE (sender_id = u.id AND receiver_id = $logged_in_user_id) 
               OR (sender_id = $logged_in_user_id AND receiver_id = u.id) 
            ORDER BY timestamp DESC LIMIT 1
        ) AS last_message_time,
        (
            SELECT COUNT(id) 
            FROM messages 
            WHERE sender_id = u.id AND receiver_id = $logged_in_user_id AND is_read = FALSE
        ) AS unread_count
    FROM messages m
    JOIN users u 
      ON (CASE
              WHEN m.sender_id = $logged_in_user_id THEN m.receiver_id
              ELSE m.sender_id
          END = u.id)
    WHERE m.sender_id = $logged_in_user_id OR m.receiver_id = $logged_in_user_id
    ORDER BY last_message_time DESC
");

// Active chat details
$active_chat_participant_id = null;
$active_chat_participant_name = "Select a conversation";
$active_chat_participant_image = "../images/default-user.png"; 

if (isset($_GET['participant_id']) && is_numeric($_GET['participant_id'])) {
    $selected_participant_id = (int)$_GET['participant_id'];
    $participant_details_query = mysqli_query($con, "SELECT name, image FROM users WHERE id = $selected_participant_id");
    if (mysqli_num_rows($participant_details_query) > 0) {
        $participant_details = mysqli_fetch_assoc($participant_details_query);
        $active_chat_participant_id = $selected_participant_id;
        $active_chat_participant_name = htmlspecialchars($participant_details['name']);
        $active_chat_participant_image = !empty($participant_details['image']) 
            ? '../' . htmlspecialchars($participant_details['image']) 
            : '../images/default-user.png';
    }
}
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
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <?php include 'includes/header.php'; ?>

            <div class="container-fluid messages-container-wrapper py-4">
                <div class="container messages-card shadow-lg rounded-4">
                    <div class="row g-0 h-100">
                        <!-- Left Sidebar: Conversations List -->
                        <div class="col-lg-4 col-md-5 border-end d-flex flex-column">
                            <div class="p-3 border-bottom bg-light">
                                <h5 class="fw-bold mb-0"><i class="fas fa-comments me-2"></i>Conversations</h5>
                            </div>
                            <div class="list-group list-group-flush flex-grow-1 overflow-auto conversations-list">
                                <?php if (mysqli_num_rows($conversations_query) > 0) : ?>
                                    <?php while ($conv = mysqli_fetch_assoc($conversations_query)) :
                                        $conv_participant_image = !empty($conv['participant_image']) ? '../' . $conv['participant_image'] : '../images/default-user.png';
                                        $is_active_conv = ($conv['participant_id'] == $active_chat_participant_id) ? 'active' : '';
                                    ?>
                                        <a href="messages.php?participant_id=<?php echo htmlspecialchars($conv['participant_id']); ?>"
                                        class="list-group-item list-group-item-action py-3 px-3 <?php echo $is_active_conv; ?>">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars($conv_participant_image); ?>" 
                                                    alt="<?php echo htmlspecialchars($conv['participant_name']); ?>" 
                                                    class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($conv['participant_name']); ?></h6>
                                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 180px;">
                                                        <?php echo htmlspecialchars($conv['last_message'] ?? 'No messages yet'); ?>
                                                    </p>
                                                </div>
                                                <?php if ($conv['unread_count'] > 0) : ?>
                                                    <span class="badge bg-danger rounded-pill ms-auto"><?php echo htmlspecialchars($conv['unread_count']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <div class="p-3 text-center text-muted">No conversations yet.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Right Column: Chat Window -->
                        <div class="col-lg-8 col-md-7 d-flex flex-column">
                            <div class="p-3 border-bottom bg-light chat-header">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo htmlspecialchars($active_chat_participant_image); ?>"
                                        alt="<?php echo $active_chat_participant_name; ?>"
                                        class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <h5 class="fw-bold mb-0"><?php echo $active_chat_participant_name; ?></h5>
                                </div>
                            </div>

                            <div class="chat-messages flex-grow-1 p-3 overflow-auto" id="chatMessages">
                                <?php if ($active_chat_participant_id) : ?>
                                    <!-- Messages will be loaded here dynamically by JavaScript -->
                                    <div class="text-center text-muted py-5">Loading messages...</div>
                                <?php else : ?>
                                    <div class="text-center text-muted py-5">
                                        <i class="fas fa-comments fa-3x mb-3 text-primary"></i>
                                        <p class="lead">Select a conversation to start chatting.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="p-3 border-top bg-light chat-input-area">
                                <?php if ($active_chat_participant_id) : ?>
                                    <form id="messageForm" class="d-flex">
                                        <input type="hidden" name="receiver_id" value="<?php echo htmlspecialchars($active_chat_participant_id); ?>">
                                        <textarea class="form-control me-2 rounded-pill" rows="1" placeholder="Type your message..." id="messageInput" required></textarea>
                                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                                            <i class="fas fa-paper-plane"></i> Send
                                        </button>
                                    </form>
                                <?php else : ?>
                                    <div class="alert alert-info text-center mb-0">Select a user from the left to send a message.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="/js/messages.js"></script>
</body>
</html>