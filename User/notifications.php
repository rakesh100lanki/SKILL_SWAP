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
    
    // Prevent form resubmission on refresh
    header("Location: notifications.php?cleared=1");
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
    <title>SkillSwap - Notifications</title>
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
  
            <div class="container mt-5">
                <!-- Success Message -->
                <?php if (isset($_GET['cleared'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ✅ All notifications cleared successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Your Notifications</h3>
                    <button type="button" class="btn btn-danger btn-sm" onclick="clearAllNotifications()" id="clearAllBtn">
                        🗑 Clear All
                    </button>
                </div>

                <?php if (mysqli_num_rows($noti_query) > 0): ?>
                    <ul class="list-group">
                        <?php while ($noti = mysqli_fetch_assoc($noti_query)): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center 
                                <?php echo $noti['is_read'] ? '' : 'list-group-item-warning'; ?>">
                                <span><?php echo htmlspecialchars($noti['message']); ?></span>
                                <small class="text-muted"><?php echo date("d M Y H:i", strtotime($noti['created_at'])); ?></small>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">No notifications yet.</p>
                <?php endif; ?>

                <a href="dashboard.php" class="btn btn-primary mt-3">⬅ Back to Dashboard</a>
            </div>
        </main>
    </div>

    <script>
    function clearAllNotifications() {
        if (confirm('Are you sure you want to clear all notifications?')) {
            // Disable button to prevent double clicks
            const btn = document.getElementById('clearAllBtn');
            btn.disabled = true;
            btn.innerHTML = 'Clearing...';
            
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'clear_all';
            input.value = '1';
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    // Prevent form resubmission on page refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>