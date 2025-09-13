<?php
session_start();
include_once '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
        header('location: login.php'); // Redirect to login if not logged in
        exit();
}

$sender_id     = $_SESSION['user_id'];
$receiver_id = mysqli_real_escape_string($con, $_POST['receiver_id'] ?? '');
$requested_skill = mysqli_real_escape_string($con, $_POST['requested_skill'] ?? ''); // Matches profile.php form
$message = mysqli_real_escape_string($con, $_POST['message'] ?? ''); // Matches profile.php form



$user_id = $_SESSION['user_id'];
// --- Count requests ---
$received_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM requests WHERE receiver_id = $user_id"))['total'];
$sent_count     = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM requests WHERE (sender_id = $user_id OR receiver_id = $user_id) AND status='pending  '"))['total'];
$active_count   = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM requests WHERE (sender_id = $user_id OR receiver_id = $user_id) AND status='active'"))['total'];
$completed_count= mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM requests WHERE (sender_id = $user_id OR receiver_id = $user_id) AND status='completed'"))['total'];

$logged_in_user_id = $_SESSION['user_id'];

// --- Fetch Received Requests ---
$received_query = mysqli_query($con, "
    SELECT r.*, u.name as sender_name, u.image as sender_image
    FROM requests r
    JOIN users u ON r.sender_id = u.id
    WHERE r.receiver_id = '$logged_in_user_id' AND r.status = 'pending'
    ORDER BY r.created_at DESC
");
$received_count = mysqli_num_rows($received_query);


// --- Fetch Sent Requests ---
$sent_query = mysqli_query($con, "
    SELECT r.*, u.name as receiver_name, u.image as receiver_image
    FROM requests r
    JOIN users u ON r.receiver_id = u.id
    WHERE r.sender_id = '$logged_in_user_id'
    ORDER BY r.created_at DESC
");
$sent_count = mysqli_num_rows($sent_query);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap - Requests</title>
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

            <!-- Requests Content -->
            <div class="container-fluid p-4">
                <div class="row mb-4">
                    <div class="col-12">
                        <h1 class="h3 mb-3">Skill Swap Requests</h1>
                        <p class="text-muted">Manage your incoming and outgoing skill swap requests.</p>
                    </div>
                </div>

                <!-- Request Tabs -->
                <div class="card">
                    <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="requestTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="received-tab" data-bs-toggle="pill" data-bs-target="#received" type="button" role="tab">
                                Received (<?php echo $received_count; ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="sent-tab" data-bs-toggle="pill" data-bs-target="#sent" type="button" role="tab">
                                Sent (<?php echo $sent_count; ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="active-tab" data-bs-toggle="pill" data-bs-target="#active" type="button" role="tab">
                                Active (<?php echo $active_count; ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="completed-tab" data-bs-toggle="pill" data-bs-target="#completed" type="button" role="tab">
                                Completed (<?php echo $completed_count; ?>)
                            </button>
                        </li>
                    </ul>
                        <button class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#newRequestModal">
                            <i class="bi bi-plus-lg"></i> New Request
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="tab-content" id="requestTabContent">
                            
            <!-- ✅ Received Requests -->
<div class="tab-pane fade show active" id="received" role="tabpanel">
    <div id="receivedRequests">
        <?php
        $received_query = mysqli_query($con, "
            SELECT r.*, u.name AS sender_name 
            FROM requests r
            JOIN users u ON r.sender_id = u.id
            WHERE r.receiver_id = $user_id AND r.status = 'pending'
            ORDER BY r.created_at DESC
        ");

        if (mysqli_num_rows($received_query) > 0) {
            while ($req = mysqli_fetch_assoc($received_query)) {
                ?>
                <div class="alert alert-light border d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong><?= htmlspecialchars($req['sender_name']) ?></strong> sent you a request 
                        <span class="badge bg-warning text-dark"><?= htmlspecialchars($req['status']) ?></span>
                    </div>
                    <div class="ms-3">
                        <!-- Accept & Schedule Form -->
                        <form action="schedule_swap.php" method="POST" class="mb-2">
                            <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                            <input type="datetime-local" name="scheduled_date" class="form-control mb-2" required>
                            <input type="url" name="meeting_link" placeholder="https://meet.google.com/xyz" class="form-control mb-2" required>
                            <button type="submit" name="accept" class="btn btn-success btn-sm">Accept & Schedule</button>
                        </form>

                        <!-- Reject Form -->
                        <form action="schedule_swap.php" method="POST">
                            <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                            <button type="submit" name="reject" class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='text-muted'>No received requests</p>";
        }
        ?>
    </div>
</div>



            <!-- ✅ Sent Requests -->
            <div class="tab-pane fade" id="sent" role="tabpanel">
                <div id="sentRequests">
                    <?php
                    $sent_query = mysqli_query($con, "
                        SELECT r.*, u.name AS receiver_name 
                        FROM requests r
                        JOIN users u ON r.receiver_id = u.id
                        WHERE r.sender_id = $user_id AND r.status = 'pending'
                        ORDER BY r.created_at DESC
                    ");

                    if (mysqli_num_rows($sent_query) > 0) {
                        while ($req = mysqli_fetch_assoc($sent_query)) {
                            echo "<div class='alert alert-light border mb-2'>
                                    You sent request to <strong>{$req['receiver_name']}</strong> 
                                    <span class='badge bg-warning text-dark'>{$req['status']}</span>
                                  </div>";
                        }
                    } else {
                        echo "<p class='text-muted'>No sent requests</p>";
                    }
                    ?>
                </div>
            </div>

            <!-- ✅ Active Requests -->
<div class="tab-pane fade" id="active" role="tabpanel">
    <div id="activeRequests">
        <?php
        $active_query = mysqli_query($con, "
            SELECT r.*, 
                CASE WHEN r.sender_id = $user_id THEN u2.name ELSE u1.name END as other_user
            FROM requests r
            JOIN users u1 ON r.sender_id = u1.id
            JOIN users u2 ON r.receiver_id = u2.id
            WHERE (r.sender_id = $user_id OR r.receiver_id = $user_id) AND r.status='active'
            ORDER BY r.created_at DESC
        ");

        if (mysqli_num_rows($active_query) > 0) {
            while ($req = mysqli_fetch_assoc($active_query)) {
                echo "
                <div class='alert alert-success border mb-2 d-flex justify-content-between align-items-center'>
                    <div>
                        Active request with <strong>{$req['other_user']}</strong>
                    </div>
                    <form method='POST' action='complete_request.php' class='m-0'>
                        <input type='hidden' name='request_id' value='{$req['id']}'>
                        <button type='submit' name='complete' class='btn btn-sm btn-primary'>
                            Mark Completed
                        </button>
                    </form>
                </div>";
            }
        } else {
            echo "<p class='text-muted'>No active requests</p>";
        }
        ?>
    </div>
</div>


            <!-- ✅ Completed Requests -->
            <div class="tab-pane fade" id="completed" role="tabpanel">
                <div id="completedRequests">
                    <?php
                    $completed_query = mysqli_query($con, "
                        SELECT r.*, 
                            CASE WHEN r.sender_id = $user_id THEN u2.name ELSE u1.name END as other_user
                        FROM requests r
                        JOIN users u1 ON r.sender_id = u1.id
                        JOIN users u2 ON r.receiver_id = u2.id
                        WHERE (r.sender_id = $user_id OR r.receiver_id = $user_id) AND r.status='completed'
                        ORDER BY r.created_at DESC
                    ");

                    if (mysqli_num_rows($completed_query) > 0) {
                        while ($req = mysqli_fetch_assoc($completed_query)) {
                            echo "<div class='alert alert-info border mb-2'>
                                    Completed request with <strong>{$req['other_user']}</strong>
                                  </div>";
                        }
                    } else {
                        echo "<p class='text-muted'>No completed requests</p>";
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

    <!-- Request Details Modal -->
    <div class="modal fade" id="requestDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="requestDetailsContent">
                    <!-- Request details will be loaded here -->
                </div>
                <div class="modal-footer" id="requestDetailsActions">
                    <!-- Action buttons will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- New Request Modal -->
    <div class="modal fade" id="newRequestModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Send Skill Swap Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="newRequestForm">
                        <div class="mb-3">
                            <label for="requestTo" class="form-label">Send to</label>
                            <input type="text" class="form-control" id="requestTo" placeholder="Search users...">
                        </div>
                        <div class="mb-3">
                            <label for="skillWanted" class="form-label">Skill I want to learn</label>
                            <select class="form-select" id="skillWanted">
                                <option value="">Select a skill...</option>
                                <option value="python">Python</option>
                                <option value="design">UI/UX Design</option>
                                <option value="marketing">Digital Marketing</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="skillOffered" class="form-label">Skill I can offer</label>
                            <select class="form-select" id="skillOffered">
                                <option value="">Select a skill...</option>
                                <option value="javascript">JavaScript</option>
                                <option value="react">React</option>
                                <option value="nodejs">Node.js</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="requestMessage" class="form-label">Message</label>
                            <textarea class="form-control" id="requestMessage" rows="4" placeholder="Introduce yourself and explain what you're looking for..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="preferredTime" class="form-label">Preferred Time</label>
                            <select class="form-select" id="preferredTime">
                                <option value="weekends">Weekends</option>
                                <option value="weekday-evenings">Weekday evenings</option>
                                <option value="flexible">Flexible</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="sendRequest()">Send Request</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="js/requests.js"></script>
    <script>
        function sendRequest() {
    const receiver_id = document.getElementById('requestTo').value; 
    const skill_wanted = document.getElementById('skillWanted').value;
    const skill_offered = document.getElementById('skillOffered').value;
    const request_message = document.getElementById('requestMessage').value;
    const preferred_time = document.getElementById('preferredTime').value;

    fetch('send_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `receiver_id=${encodeURIComponent(receiver_id)}&skill_wanted=${encodeURIComponent(skill_wanted)}&skill_offered=${encodeURIComponent(skill_offered)}&request_message=${encodeURIComponent(request_message)}&preferred_time=${encodeURIComponent(preferred_time)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Request sent successfully!');
            location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(err => console.error('Network error:', err));
}

    </script>
</body>
</html>