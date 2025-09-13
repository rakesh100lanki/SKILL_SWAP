<?php
session_start();
include_once '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


// ✅ Clear all notifications if requested
if (isset($_POST['clear_all'])) {
    mysqli_query($con, "DELETE FROM notifications WHERE user_id = '$user_id'");
    header("Location: notifications.php");
    exit();
}

// ✅ Fetch all notifications
$noti_query = mysqli_query($con, "
    SELECT * FROM notifications 
    WHERE user_id = '$user_id'
    ORDER BY created_at DESC
");

// ✅ Mark all as read
mysqli_query($con, "UPDATE notifications SET is_read = 1 WHERE user_id = '$user_id'");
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <?php include 'includes/header.php'; ?>
  

            <div class="container mt-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Your Notifications</h3>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to clear all notifications?');">
                        <button type="submit" name="clear_all" class="btn btn-danger btn-sm">
                            🗑 Clear All
                        </button>
                    </form>
                </div>

                <?php if (mysqli_num_rows($noti_query) > 0): ?>
                    <ul class="list-group">
                        <?php while ($noti = mysqli_fetch_assoc($noti_query)) { ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center 
                                <?php echo $noti['is_read'] ? '' : 'list-group-item-warning'; ?>">
                                <span><?php echo htmlspecialchars($noti['message']); ?></span>
                                <small class="text-muted"><?php echo date("d M Y H:i", strtotime($noti['created_at'])); ?></small>
                            </li>
                        <?php } ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">No notifications yet.</p>
                <?php endif; ?>

                <a href="dashboard.php" class="btn btn-primary mt-3">⬅ Back to Dashboard</a>
            </div>
            </body>
            </html>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>