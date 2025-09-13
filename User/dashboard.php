<?php
session_start();
require '../Database/db.php';

    if (isset($_SESSION['user_id'])) {
    // User is logged in, show dashboard content
    } else {
        // User is not logged in, redirect to login page
        header("Location: login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];
    $active_swaps = mysqli_fetch_assoc(mysqli_query(
        $con,
        "SELECT COUNT(*) as total FROM requests 
        WHERE (sender_id = $user_id OR receiver_id = $user_id) AND status = 'active'"
    ))['total'];
    $completed_swaps = mysqli_fetch_assoc(mysqli_query(
    $con,
    "SELECT COUNT(*) as total FROM requests 
     WHERE (sender_id = $user_id OR receiver_id = $user_id) AND status = 'completed'"
))['total'];

    // --- My Skills ---
    $my_skills = mysqli_fetch_assoc(mysqli_query(
        $con,
        "SELECT COUNT(*) as total FROM user_skills WHERE user_id = $user_id"
    ))['total'];

    $user_id = $_SESSION['user_id'];

    $query = mysqli_query($con, "
        SELECT ss.*, 
            CASE WHEN r.sender_id = $user_id THEN u2.name ELSE u1.name END AS other_user
        FROM swap_schedule ss
        JOIN requests r ON ss.request_id = r.id
        JOIN users u1 ON r.sender_id = u1.id
        JOIN users u2 ON r.receiver_id = u2.id
        WHERE (r.sender_id = $user_id OR r.receiver_id = $user_id)
        AND ss.status = 'upcoming'
        ORDER BY ss.scheduled_date ASC
    ");

   
    $user_id = $_SESSION['user_id'];

    $upcoming_query = mysqli_query($con, "
        SELECT r.scheduled_date, r.meeting_link,
            CASE WHEN r.sender_id = $user_id THEN u2.name ELSE u1.name END AS other_user
        FROM requests r
        JOIN users u1 ON r.sender_id = u1.id
        JOIN users u2 ON r.receiver_id = u2.id
        WHERE (r.sender_id = $user_id OR r.receiver_id = $user_id)
        AND r.status = 'active'
        AND r.scheduled_date IS NOT NULL
        ORDER BY r.scheduled_date ASC
    ");
    
mysqli_query($con, "
    UPDATE requests 
    SET status = 'completed' 
    WHERE status = 'active' AND scheduled_date < NOW()
");

$notifications_query = mysqli_query($con, "
    SELECT r.id, r.status, r.created_at, u.name AS sender_name
    FROM requests r
    JOIN users u ON r.sender_id = u.id
    WHERE r.receiver_id = $user_id
    ORDER BY r.created_at DESC
    LIMIT 5
");



$sessions_query = mysqli_query($con, "
    SELECT r.scheduled_date, r.meeting_link,
           CASE WHEN r.sender_id = $user_id THEN u2.name ELSE u1.name END AS other_user
    FROM requests r
    JOIN users u1 ON r.sender_id = u1.id
    JOIN users u2 ON r.receiver_id = u2.id
    WHERE (r.sender_id = $user_id OR r.receiver_id = $user_id)
      AND r.status = 'active'
      AND r.scheduled_date IS NOT NULL
    ORDER BY r.scheduled_date ASC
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
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <?php include 'includes/header.php'; ?>

            <!-- Dashboard Content -->
            <div class="container-fluid p-4">
                <div class="row mb-4">
                    <div class="col-12">
                        <h1 class="h3 mb-3">Welcome back, rakesh!</h1>
                        <p class="text-muted">Here's what's happening with your skill swaps today.</p>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-primary">
                                        <i class="bi bi-arrow-repeat text-white"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="mb-0"><?php echo $active_swaps; ?></h3>
                                        <p class="text-muted mb-0">Active Swaps</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-success">
                                        <i class="bi bi-check-circle text-white"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="mb-0"><?php echo $completed_swaps; ?></h3>
                                        <p class="text-muted mb-0">Completed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-warning">
                                        <i class="bi bi-lightbulb text-white"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="mb-0"><?php echo $my_skills; ?></h3>
                                        <p class="text-muted mb-0">My Skills</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-warning">
                                    <i class="bi bi-coin text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <?php
                                    // ✅ Get logged-in user id
                                    $user_id = $_SESSION['user_id'];

                                    // ✅ Fetch balance from user_tokens table
                                    $token_query = mysqli_query($con, "SELECT balance FROM tokens WHERE user_id = $user_id");
                                    $token_data  = mysqli_fetch_assoc($token_query);

                                    // ✅ If no record, set 0
                                    $balance = $token_data ? $token_data['balance'] : 0;
                                    ?>
                                    <h3 class="mb-0"><?php echo $balance; ?></h3>
                                    <p class="text-muted mb-0">My Tokens</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                </div>

                <div class="row">
                    <!-- Recent Activity -->
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <div class="activity-feed" id="activityFeed">
                                    <!-- Activities will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="search.html" class="btn btn-primary">
                                        <i class="bi bi-search me-2"></i>Find Skills
                                    </a>
                                    <a href="skills.html" class="btn btn-success">
                                        <i class="bi bi-plus-circle me-2"></i>Add New Skill
                                    </a>
                                    <a href="request.php" class="btn btn-warning">
                                        <i class="bi bi-arrow-repeat me-2"></i>View Requests
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Sessions -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Upcoming Sessions</h5>
                            </div>
                            <div class="card-body">
                                <div class="upcoming-sessions" id="upcomingSessions">
                                    <?php
                                        if (mysqli_num_rows($upcoming_query) > 0) {
                                            while ($session = mysqli_fetch_assoc($upcoming_query)) {
                                                echo "
                                                <div class='border rounded p-3 mb-2'>
                                                    <strong>With: {$session['other_user']}</strong><br>
                                                    <b>Date:</b> " . date("d M Y, h:i A", strtotime($session['scheduled_date'])) . "<br>
                                                    <b>Meeting Link:</b> " . 
                                                    (!empty($session['meeting_link']) 
                                                        ? "<a href='{$session['meeting_link']}' target='_blank' class='btn btn-sm btn-primary mt-2'>Join Session</a>" 
                                                        : "<span class='text-muted'>Not provided</span>") . "
                                                </div>";
                                            }
                                        } else {
                                            echo "<p class='text-muted'>No upcoming sessions</p>";
                                        }
                                    ?>

                                </div>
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
</body>
</html>