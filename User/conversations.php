<?php
session_start();
include '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// First, get unique conversation IDs
$unique_conversations_query = mysqli_query($con, "
    SELECT DISTINCT c.id
    FROM conversations c
    WHERE (c.user1_id = $user_id OR c.user2_id = $user_id)
    AND c.status = 'active'
    ORDER BY c.created_at DESC
");

$conversations = [];
while ($row = mysqli_fetch_assoc($unique_conversations_query)) {
    $conv_id = $row['id'];
    
    // Get details for each unique conversation
    $conv_details_query = mysqli_query($con, "
       SELECT 
        c.id,
        c.request_id,
        c.created_at,
        c.updated_at,
        CASE 
            WHEN c.user1_id = $user_id THEN u2.name 
            ELSE u1.name 
        END as other_user_name,
        CASE 
            WHEN c.user1_id = $user_id THEN u2.image 
            ELSE u1.image 
        END as other_user_image,
        (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id AND m.receiver_id = $user_id AND m.is_read = 0) as unread_count,
        (SELECT message FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message,
        (SELECT created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_time,
        (SELECT GROUP_CONCAT(DISTINCT r.requested_skill SEPARATOR ', ') 
         FROM requests r 
         WHERE r.conversation_id = c.id AND r.status = 'active') as skills,
        COUNT(DISTINCT r.id) as active_requests_count
    FROM conversations c
    JOIN users u1 ON c.user1_id = u1.id
    JOIN users u2 ON c.user2_id = u2.id
    LEFT JOIN requests r ON c.id = r.conversation_id AND r.status = 'active'
    WHERE (c.user1_id = $user_id OR c.user2_id = $user_id)
    AND c.status = 'active'
    GROUP BY c.id, c.request_id, c.created_at, c.updated_at, other_user_name, other_user_image
    ORDER BY last_message_time DESC, c.updated_at DESC

    ");
    
    if ($conv_details_query && mysqli_num_rows($conv_details_query) > 0) {
        $conversations[] = mysqli_fetch_assoc($conv_details_query);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Conversations - SkillSwap</title>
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
            
            <div class="container-fluid p-4">
                <div class="row mb-4">
                    <div class="col-12">
                        <h1 class="h3 mb-3">My Conversations</h1>
                        <p class="text-muted">Chat with your skill swap partners.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <?php if (count($conversations) > 0): ?>
                                    <div class="list-group">
                                        <?php foreach ($conversations as $conv): ?>
                                            <a href="chat.php?conversation_id=<?php echo $conv['id']; ?>" 
                                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center flex-grow-1">
                                                    <?php if (!empty($conv['other_user_image'])): ?>
                                                        <img src="images/profiles/<?php echo htmlspecialchars($conv['other_user_image']); ?>" 
                                                             alt="<?php echo htmlspecialchars($conv['other_user_name']); ?>" 
                                                             class="rounded-circle me-3" width="50" height="50"
                                                             style="object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3" 
                                                             style="width: 50px; height: 50px;">
                                                            <i class="bi bi-person text-white"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($conv['other_user_name']); ?></h6>
                                                        <p class="mb-1 text-muted">
                                                            <?php if (!empty($conv['skills'])): ?>
                                                                Skills: <?php echo htmlspecialchars($conv['skills']); ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">No active skills</span>
                                                            <?php endif; ?>
                                                        </p>
                                                        <?php if (!empty($conv['last_message'])): ?>
                                                            <small class="text-muted">
                                                                <?php echo htmlspecialchars(substr($conv['last_message'], 0, 50)); ?>
                                                                <?php echo strlen($conv['last_message']) > 50 ? '...' : ''; ?>
                                                            </small>
                                                        <?php else: ?>
                                                            <small class="text-muted">No messages yet</small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="text-end ms-3">
                                                    <?php if ($conv['unread_count'] > 0): ?>
                                                        <span class="badge bg-primary rounded-pill mb-2"><?php echo $conv['unread_count']; ?></span>
                                                        <br>
                                                    <?php endif; ?>
                                                    <?php if (!empty($conv['last_message_time'])): ?>
                                                        <small class="text-muted">
                                                            <?php echo date('M j', strtotime($conv['last_message_time'])); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-chat-dots display-1 text-muted"></i>
                                        <h4 class="mt-3">No conversations yet</h4>
                                        <p class="text-muted">Start a skill swap to begin chatting with other users.</p>
                                        <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>