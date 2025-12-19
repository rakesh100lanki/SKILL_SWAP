<?php
// Ensure DB and session are available
include_once '../Database/db.php';
if (!isset($_SESSION)) { session_start(); }

$user_id = $_SESSION['user_id'] ?? 0;

// Count unread notifications
$noti_count_query = mysqli_query($con, "
    SELECT COUNT(*) as total 
    FROM notifications 
    WHERE user_id = '$user_id' AND is_read = 0
");
$noti_count_row = mysqli_fetch_assoc($noti_count_query);
$noti_count = $noti_count_row['total'];
?>

<nav id="sidebar" class="sidebar">
    <div class="sidebar-content">
        <div class="sidebar-brand">
            <h4><i class="bi bi-arrow-left-right"></i> SkillSwap</h4>
        </div>

        <ul class="sidebar-nav">
            <?php
            // Get the current page filename
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'myprofile.php') ? 'active' : ''; ?>" href="myprofile.php?user_id=<?php echo $_SESSION['user_id']; ?>">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'myskills.php') ? 'active' : ''; ?>" href="myskills.php">
                    <i class="bi bi-lightbulb"></i> My Skills
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'request.php') ? 'active' : ''; ?>" href="request.php">
                    <i class="bi bi-arrow-repeat"></i> Requests
                </a>
            </li>
             
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'search.php') ? 'active' : ''; ?>" href="search.php">
                    <i class="bi bi-search"></i> Find Skills
                </a>
            </li>
           <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'notifications.php') ? 'active' : ''; ?>" href="notifications.php">
                    <i class="bi bi-bell"></i> Notifications
                    <span id="notificationBadge" class="badge bg-warning">
                        0
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'conversations.php') ? 'active' : ''; ?>" href="conversations.php">
                    <i class="bi bi-chat-dots"></i>
                    Conversations
                    <?php
                    // Show unread message count
                    if (isset($_SESSION['user_id'])) {
                        $user_id = $_SESSION['user_id'];
                        $unread_query = mysqli_query($con, "
                            SELECT COUNT(*) as unread_count 
                            FROM messages 
                            WHERE receiver_id = $user_id AND is_read = 0
                        ");
                        if ($unread_query && $unread_count = mysqli_fetch_assoc($unread_query)['unread_count']) {
                            if ($unread_count > 0) {
                                echo '<span class="badge bg-primary ms-2">' . $unread_count . '</span>';
                            }
                        }
                    }
                    ?>
                </a>
            </li>
            <?php
// Only show if user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Get active conversations for sidebar notifications
    $active_chats_query = mysqli_query($con, "
        SELECT c.id, u.name as other_user_name 
        FROM conversations c
        JOIN users u ON (CASE WHEN c.user1_id = $user_id THEN c.user2_id ELSE c.user1_id END) = u.id
        WHERE (c.user1_id = $user_id OR c.user2_id = $user_id) 
        AND c.status = 'active'
        LIMIT 5
    ");
    
    $active_chats_count = mysqli_num_rows($active_chats_query);
}
?>


           
        </ul>
        
        
        <div class="sidebar-footer">
            <a href="logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>