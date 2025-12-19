<?php
session_start();
include_once '../Database/db.php';

// Initialize profile_user to null
$profile_user = null;
$user_id = null;



// Check if a user ID is provided in the URL
if (isset($_GET['user_id']) && is_numeric($_GET['user_id'])) {
    $user_id = mysqli_real_escape_string($con, $_GET['user_id']); // Sanitize input

    // Fetch user details from the database
    $user_query = mysqli_query($con, "SELECT * FROM users WHERE id = '$user_id'");
    
    if (mysqli_num_rows($user_query) > 0) {
        $profile_user = mysqli_fetch_assoc($user_query);
    }

    if(isset($_POST['send_request'])) {
    $sender_id = mysqli_real_escape_string($con, $_POST['sender_id']);
    $receiver_id = mysqli_real_escape_string($con, $_POST['receiver_id']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $requested_skill = mysqli_real_escape_string($con, $_POST['requested_skill']);
    
    // 🚫 PREVENT SELF-REQUEST
    if ($sender_id == $receiver_id) {
        echo "<script>alert('Error: You cannot send a request to yourself!');</script>";
    } else {
        $check_duplicate = mysqli_query($con, "
            SELECT id FROM requests 
            WHERE sender_id = '$sender_id' 
            AND receiver_id = '$receiver_id' 
            AND requested_skill = '$requested_skill'
            AND status = 'pending'
        ");
        
        if (mysqli_num_rows($check_duplicate) > 0) {
            echo "<script>alert('You have already sent a request for this skill to this user. Please wait for their response.');</script>";
        } else {
        // Insert the request into the database
        $insert_query = mysqli_query($con, "INSERT INTO requests (sender_id, receiver_id, message, requested_skill) VALUES ('$sender_id', '$receiver_id', '$message', '$requested_skill')");

        $message = mysqli_real_escape_string($con, $_POST['message']);
        $request = mysqli_real_escape_string($con, $_POST['requested_skill']);

       

            if ($insert_query) {
                echo "<script>alert('Request sent successfully!');</script>";
            } else {
                echo "<script>alert('Error sending request. Please try again.');</script>";
            }
        }
    }   
    $user_id = $_SESSION['user_id'];
}
}

// Get the skills offered by this user for the dropdown
$skills_offered = [];
if ($profile_user && !empty($profile_user['skills'])) {
    $skills_array = explode(',', $profile_user['skills']);
    foreach ($skills_array as $skill) {
        $trimmed_skill = trim($skill);
        if (!empty($trimmed_skill)) {
            $skills_offered[] = $trimmed_skill;
        }
    }
}

// Get swap history for this user
$swap_history = [];
if ($profile_user) {
    $history_query = mysqli_query($con, "
        SELECT 
            r.*,
            CASE 
                WHEN r.sender_id = '$user_id' THEN u2.name 
                ELSE u1.name 
            END as partner_name,
            CASE 
                WHEN r.sender_id = '$user_id' THEN u2.image 
                ELSE u1.image 
            END as partner_image,
            u1.name as sender_name,
            u2.name as receiver_name,
            rat.rating as user_rating,
            rat.feedback as user_feedback
        FROM requests r
        LEFT JOIN users u1 ON r.sender_id = u1.id
        LEFT JOIN users u2 ON r.receiver_id = u2.id
        LEFT JOIN ratings rat ON (
            rat.request_id = r.id AND 
            rat.rater_id = '$user_id'
        )
        WHERE (r.sender_id = '$user_id' OR r.receiver_id = '$user_id') 
        AND r.status = 'completed'
        ORDER BY r.created_at DESC
    ");
    
    if ($history_query) {
        while ($row = mysqli_fetch_assoc($history_query)) {
            $swap_history[] = $row;
        }
    }
}

// Calculate user stats
$total_swaps = count($swap_history);
$average_rating = 0;
if ($total_swaps > 0) {
    $total_rating = 0;
    $rated_swaps = 0;
    foreach ($swap_history as $swap) {
        if (!empty($swap['user_rating'])) {
            $total_rating += $swap['user_rating'];
            $rated_swaps++;
        }
    }
    $average_rating = $rated_swaps > 0 ? round($total_rating / $rated_swaps, 1) : 0;
}

// Function to get correct image path
function getImagePath($image_filename) {
    if (empty($image_filename)) {
        return 'images/profiles/default-user.png'; // Fallback image
    }
    
    $profile_path = 'images/profiles/' . $image_filename;
    
    // Check if file exists
    if (file_exists($profile_path)) {
        return $profile_path;
    } else {
        return 'images/profiles/default-user.png'; // Fallback to default
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Skill Swap Community</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/profile.css" rel="stylesheet">
    <style>
        .swap-card {
            border-left: 4px solid #007bff;
            transition: all 0.3s ease;
        }
        .swap-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .rating-stars {
            color: #ffc107;
        }
        .skill-badge {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
        }
        .status-completed {
            background-color: #28a745;
            color: white;
        }
        .partner-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .profile-avatar img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #007bff;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .online-indicator {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 15px;
            height: 15px;
            background-color: #28a745;
            border: 2px solid white;
            border-radius: 50%;
        }
        .profile-avatar {
            position: relative;
            display: inline-block;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="fas fa-exchange-alt me-2"></i>SkillSwap
            </a>
            <button class="btn btn-outline-secondary" onclick="goBack()">
                <i class="fas fa-arrow-left me-2"></i>Back to Search
            </button>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
             <?php if ($profile_user) :?>
            <!-- Profile Sidebar -->
            <div class="col-lg-4 mb-4">
                <div class="profile-card bg-white rounded-4 shadow-lg p-4 sticky-top">
                    <div class="text-center">
                        <div class="profile-avatar mb-3">
                            <?php
                                $profile_image_path = getImagePath($profile_user['image']);
                            ?>
                            <img src="<?php echo $profile_image_path; ?>"
                                 alt="<?php echo $profile_user['name']; ?>'s Profile" class="rounded-circle" id="profileImage"
                                 onerror="this.src='images/profiles/default-user.png'">
                            <div class="online-indicator"></div>
                        </div>

                        <h2 class="fw-bold mb-2" id="profileName"><?php echo $profile_user['name']; ?></h2>
                        <div class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <span id="profileLocation"><?php echo $profile_user['location']; ?></span>
                        </div>
                        
                        <div class="text-muted mb-3">
                            <i class="fas fa-calendar me-1"></i>
                            <span>Joined <span id="joinDate"><?php echo isset($profile_user['created_at']) ? date('F Y', strtotime($profile_user['created_at'])) : 'Unknown Date'; ?></span></span>
                        </div>

                        <!-- Updated Stats Section -->
                        <div class="stats-card p-3 mb-4">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="stat-item">
                                        <div class="stat-number display-6 fw-bold"><?php echo $total_swaps; ?></div>
                                        <div class="stat-label">Total Swaps</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-item">
                                        <div class="stat-number display-6 fw-bold"><?php echo $average_rating; ?>/5</div>
                                        <div class="stat-label">Avg Rating</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="rating-display mb-3">
                            <div class="stars" id="profileRating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $average_rating ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="text-muted ms-2">(<?php echo $average_rating; ?>/5)</span>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg rounded-pill" onclick="openMessageModal()">
                                <i class="fas fa-comments me-2"></i>Start Swap Chat
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Navigation Tabs -->
                <div class="bg-white rounded-4 shadow-lg mb-4">
                    <ul class="nav nav-pills nav-fill p-3" id="profileTabs">
                        <li class="nav-item">
                            <a class="nav-link active rounded-pill" data-bs-toggle="pill" href="#overview">
                                <i class="fas fa-user me-2"></i>Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill" data-bs-toggle="pill" href="#skills">
                                <i class="fas fa-award me-2"></i>Skills
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill" data-bs-toggle="pill" href="#history">
                                <i class="fas fa-clock me-2"></i>Swap History
                                <?php if ($total_swaps > 0): ?>
                                    <span class="badge bg-primary ms-1"><?php echo $total_swaps; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content p-4">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview">
                            <div class="mb-5">
                                <h4 class="fw-bold mb-3">About</h4>
                                <p class="text-muted lh-lg" id="profileBio">
                                    <?php echo $profile_user['bio']; ?>
                                </p>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-3">Skills Offered</h4>
                                <div class="row" id="topSkills">
                                    <?php
                                    $skills_offered_array = explode(',', $profile_user['skills']);
                                    foreach ($skills_offered_array as $skill) :
                                        $trimmed_skill = trim($skill);
                                        if (!empty($trimmed_skill)) :
                                    ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="skill-card bg-gradient-primary p-3 rounded-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h6 class="fw-semibold mb-0"><?php echo htmlspecialchars($trimmed_skill); ?></h6>
                                                        <span class="badge bg-primary">Offered</span>
                                                    </div>
                                                    <small class="text-muted">General Skill</small>
                                                </div>
                                            </div>
                                    <?php
                                        endif;
                                    endforeach;
                                    ?>
                                    <?php if (empty($profile_user['skills'])): ?>
                                        <div class="col-12"><p class="text-muted">No skills listed yet.</p></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Skills Tab -->
                        <div class="tab-pane fade" id="skills">
                            <div class="mb-5">
                                <h4 class="fw-bold mb-3 text-success">
                                    <i class="fas fa-award me-2"></i>Skills I Can Offer
                                </h4>
                                <div class="row" id="skillsOffered">
                                    <?php
                                    $skills_offered_array = explode(',', $profile_user['skills']);
                                    foreach ($skills_offered_array as $skill) :
                                        $trimmed_skill = trim($skill);
                                        if (!empty($trimmed_skill)) :
                                    ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="skill-card bg-success-subtle border border-success-subtle p-3 rounded-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h6 class="fw-semibold mb-0"><?php echo htmlspecialchars($trimmed_skill); ?></h6>
                                                        <span class="badge bg-success">Available</span>
                                                    </div>
                                                    <small class="text-muted">General Skill</small>
                                                </div>
                                            </div>
                                    <?php
                                        endif;
                                    endforeach;
                                    ?>
                                    <?php if (empty($profile_user['skills'])): ?>
                                        <div class="col-12"><p class="text-muted">No skills listed yet.</p></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div>
                                <h4 class="fw-bold mb-3 text-primary">
                                    <i class="fas fa-graduation-cap me-2"></i>Skills I Want to Learn
                                </h4>
                                <div class="row" id="skillsWanted">
                                    <?php
                                    $interests_array = explode(',', $profile_user['interest']);
                                    foreach ($interests_array as $interest) :
                                        $trimmed_interest = trim($interest);
                                        if (!empty($trimmed_interest)) :
                                    ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="skill-card bg-primary-subtle border border-primary-subtle p-3 rounded-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h6 class="fw-semibold mb-0"><?php echo htmlspecialchars($trimmed_interest); ?></h6>
                                                        <span class="badge bg-warning">Seeking</span>
                                                    </div>
                                                    <small class="text-muted">General Interest</small>
                                                </div>
                                            </div>
                                    <?php
                                        endif;
                                    endforeach;
                                    ?>
                                    <?php if (empty($profile_user['interest'])): ?>
                                        <div class="col-12"><p class="text-muted">No learning interests listed yet.</p></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- History Tab -->
                        <div class="tab-pane fade" id="history">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="fw-bold mb-0">
                                    <i class="fas fa-history me-2 text-primary"></i>Swap History
                                </h4>
                                <span class="badge bg-primary fs-6"><?php echo $total_swaps; ?> Completed Swaps</span>
                            </div>

                            <?php if ($total_swaps > 0): ?>
                                <div class="row">
                                    <?php foreach ($swap_history as $swap): 
                                        $is_sender = $swap['sender_id'] == $user_id;
                                        $partner_name = $swap['partner_name'];
                                        $partner_image = $swap['partner_image'];
                                        $partner_image_path = getImagePath($partner_image);
                                        $swap_date = !empty($swap['created_at']) ? date('F j, Y', strtotime($swap['created_at'])) : 'Date not available';
                                    ?>
                                        <div class="col-12 mb-4">
                                            <div class="swap-card bg-white rounded-4 shadow-sm p-4">
                                                <div class="row align-items-center">
                                                    <div class="col-md-8">
                                                        <div class="d-flex align-items-center mb-3">
                                                            <img src="<?php echo $partner_image_path; ?>" 
                                                                 alt="<?php echo htmlspecialchars($partner_name); ?>" 
                                                                 class="partner-avatar me-3"
                                                                 onerror="this.src='images/profiles/default-user.png'">
                                                            <div>
                                                                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($partner_name); ?></h5>
                                                                <p class="text-muted mb-0">
                                                                    <?php echo $is_sender ? 'You taught' : 'You learned'; ?>: 
                                                                    <span class="badge skill-badge"><?php echo htmlspecialchars($swap['requested_skill']); ?></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        
                                                        <?php if (!empty($swap['user_rating'])): ?>
                                                            <div class="mb-2">
                                                                <span class="fw-semibold">Your Rating:</span>
                                                                <div class="rating-stars d-inline-block ms-2">
                                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                        <i class="fas fa-star <?php echo $i <= $swap['user_rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                                                    <?php endfor; ?>
                                                                    <span class="ms-1">(<?php echo $swap['user_rating']; ?>/5)</span>
                                                                </div>
                                                            </div>
                                                            <?php if (!empty($swap['user_feedback'])): ?>
                                                                <div class="mb-2">
                                                                    <span class="fw-semibold">Your Feedback:</span>
                                                                    <p class="text-muted mb-0">"<?php echo htmlspecialchars($swap['user_feedback']); ?>"</p>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            <div class="text-muted">
                                                                <i class="fas fa-info-circle me-1"></i>
                                                                No rating provided for this swap
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <div class="col-md-4 text-md-end">
                                                        <div class="mb-2">
                                                            <span class="badge status-completed">
                                                                <i class="fas fa-check-circle me-1"></i>Completed
                                                            </span>
                                                        </div>
                                                        <div class="text-muted">
                                                            <small>
                                                                <i class="fas fa-calendar me-1"></i>
                                                                <?php echo $swap_date; ?>
                                                            </small>
                                                        </div>
                                                        <?php if (!empty($swap['scheduled_date'])): ?>
                                                            <div class="text-muted">
                                                                <small>
                                                                    <i class="fas fa-clock me-1"></i>
                                                                    Scheduled: <?php echo date('M j, g:i A', strtotime($swap['scheduled_date'])); ?>
                                                                </small>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <?php if (!empty($swap['message'])): ?>
                                                    <div class="mt-3 p-3 bg-light rounded-3">
                                                        <strong>Initial Message:</strong>
                                                        <p class="mb-0 text-muted">"<?php echo htmlspecialchars($swap['message']); ?>"</p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-exchange-alt display-1 text-muted mb-4"></i>
                                        <h4 class="text-muted">No Swap History Yet</h4>
                                        <p class="text-muted mb-4">This user hasn't completed any skill swaps yet.</p>
                                        <button class="btn btn-primary rounded-pill" onclick="openMessageModal()">
                                            <i class="fas fa-comments me-2"></i>Start First Swap
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php else : ?>
                <div class="col-12 text-center py-5">
                    <h2 class="text-danger">User Not Found</h2>
                    <p class="lead">The profile you are looking for does not exist or an invalid ID was provided.</p>
                    <a href="index.php" class="btn btn-primary mt-3">Browse All Users</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Request a Swap with <?php echo htmlspecialchars($profile_user['name'] ?? 'User'); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="sender_id" value="<?php echo $_SESSION['user_id'] ?? ''; ?>">
                        <input type="hidden" name="receiver_id" value="<?php echo $user_id ?? ''; ?>">

                        <div class="mb-3">
                            <label for="requestedSkill" class="form-label">I want to learn:</label>
                            <?php if (!empty($skills_offered)): ?>
                                <select class="form-select rounded-3" id="requestedSkill" name="requested_skill" required>
                                    <option value="">-- Select a skill --</option>
                                    <?php foreach ($skills_offered as $skill): ?>
                                        <option value="<?php echo htmlspecialchars($skill); ?>">
                                            <?php echo htmlspecialchars($skill); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Choose from the skills this user offers</div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    This user hasn't listed any skills yet. Please contact them directly.
                                </div>
                                <input type="text" class="form-control rounded-3" id="requestedSkill" name="requested_skill"
                                       placeholder="e.g., Python Programming" required>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="swapMessage" class="form-label">Message:</label>
                            <textarea class="form-control rounded-3" rows="4"
                                      placeholder="Hi! I'm interested in swapping skills with you..."
                                      id="swapMessage" name="message" required></textarea>
                        </div>
                        
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                            <?php if (!empty($skills_offered)): ?>
                                <button type="submit" name="send_request" class="btn btn-primary rounded-pill">
                                    <i class="fas fa-paper-plane me-2"></i>Send Request
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary rounded-pill" disabled>
                                    <i class="fas fa-paper-plane me-2"></i>No Skills Available
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to open the message modal
            window.openMessageModal = function() {
                const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
                messageModal.show();
            };

            // Function to go back to the previous page
            window.goBack = function() {
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = 'index.php';
                }
            };
        });
    </script>
</body>
</html>