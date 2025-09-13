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
    // Handle the form submission
    $sender_id = mysqli_real_escape_string($con, $_POST['sender_id']);
    $receiver_id = mysqli_real_escape_string($con, $_POST['receiver_id']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    $request = mysqli_real_escape_string($con, $_POST['requested_skill']);

    // Insert the request into the database
    $insert_query = mysqli_query($con, "INSERT INTO requests (sender_id, receiver_id, message, requested_skill) VALUES ('$sender_id', '$receiver_id', '$message', '$request')");

    if ($insert_query) {
        echo "<script>alert('Request sent successfully!');</script>";
    } else {
        echo "<script>alert('Error sending request. Please try again.');</script>";
    }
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
                                if (!empty($profile_user['image'])) {
                                    $profile_image = "images/profiles/" . $profile_user['image'];
                                } else {
                                     $profile_image = "images/profiles/default-user.png";
                                }
                            ?>

                                
                            <img src="<?php echo $profile_image; ?>"
                                 alt="<?php echo $profile_user['name']; ?>'s Profile" class="rounded-circle" id="profileImage">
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

                        <div class="rating-display mb-3">
                            <div class="stars" id="profileRating">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <span class="text-muted ms-2">(4.8/5)</span>
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="stat-item">
                                    <div class="stat-number text-primary" id="totalSwaps">12</div>
                                    <div class="stat-label text-muted">Total Swaps</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <div class="stat-number text-success" id="completedSwaps">10</div>
                                    <div class="stat-label text-muted">Completed</div>
                                </div>
                            </div>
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
                                                            <span class="badge bg-primary">Offered</span> <!-- Placeholder badge -->
                                                        </div>
                                                        <small class="text-muted">General Skill</small> <!-- Placeholder category -->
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
                                                            <span class="badge bg-success">Available</span> <!-- Placeholder badge -->
                                                        </div>
                                                        <small class="text-muted">General Skill</small> <!-- Placeholder category -->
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
                                                            <span class="badge bg-warning">Seeking</span> <!-- Placeholder badge -->
                                                        </div>
                                                        <small class="text-muted">General Interest</small> <!-- Placeholder category -->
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
                            <h4 class="fw-bold mb-3 text-purple">
                                <i class="fas fa-clock me-2"></i>Swap History
                            </h4>
                            <div id="swapHistory">
                                <div class="swap-history-item bg-light p-3 rounded-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="fw-semibold mb-0 me-3">Mike Johnson</h6>
                                                <span class="badge bg-success">Completed</span>
                                            </div>
                                            <div class="text-muted mb-2">
                                                <strong>Offered:</strong> Web Development → 
                                                <strong>Received:</strong> Marketing Strategy
                                            </div>
                                            <small class="text-muted">December 15, 2024</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="stars mb-1">
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                            </div>
                                            <i class="fas fa-check-circle text-success"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="swap-history-item bg-light p-3 rounded-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="fw-semibold mb-0 me-3">Emma Davis</h6>
                                                <span class="badge bg-success">Completed</span>
                                            </div>
                                            <div class="text-muted mb-2">
                                                <strong>Offered:</strong> Photography → 
                                                <strong>Received:</strong> Yoga Instruction
                                            </div>
                                            <small class="text-muted">December 10, 2024</small>
                                        </div>
                                        <div class="text-end">
                                            <div class="stars mb-1">
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="fas fa-star text-warning"></i>
                                                <i class="far fa-star text-muted"></i>
                                            </div>
                                            <i class="fas fa-check-circle text-success"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="swap-history-item bg-light p-3 rounded-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="fw-semibold mb-0 me-3">Alex Rivera</h6>
                                                <span class="badge bg-warning">In Progress</span>
                                            </div>
                                            <div class="text-muted mb-2">
                                                <strong>Offered:</strong> UI/UX Design → 
                                                <strong>Received:</strong> Content Writing
                                            </div>
                                            <small class="text-muted">December 20, 2024</small>
                                        </div>
                                        <div class="text-end">
                                            <i class="fas fa-clock text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                     <form  method="POST">
                        <input type="hidden" name="sender_id" value="<?php echo $_SESSION['user_id'] ?? ''; ?>">
                        <input type="hidden" name="receiver_id" value="<?php echo $user_id ?? ''; ?>">

                        <div class="mb-3">
                        <label for="requestedSkill" class="form-label">I want to learn:</label>
                        <input type="text" class="form-control rounded-3" id="requestedSkill" name="requested_skill"
                               placeholder="e.g., Python Programming" required>
                         </div>

                        <div class="mb-3">
                        <label for="swapMessage" class="form-label">Message:</label>
                        <textarea class="form-control rounded-3" rows="4"
                                  placeholder="Hi! I'm interested in swapping skills with you..."
                                  id="swapMessage" name="message" required></textarea>
                        </div>
                    
                        
                </div>
                    <div class="modal-footer border-0">
                        <button class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="send_request" class="btn btn-primary rounded-pill">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/profile.js">
        <script>
            document.addEventListener('DOMContentLoaded', function() {
    // Function to submit the request form
    window.submitRequest = function() {
        const form = document.getElementById('requestForm');
        if (form.checkValidity()) {
            form.submit(); // Submits the form to request.php
        } else {
            form.reportValidity(); // Shows built-in browser validation messages
        }
    };

    window.openMessageModal = function() {
    };
    window.goBack = function() {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = 'index.php'; // Fallback to homepage
        }
    };
});
document.addEventListener('DOMContentLoaded', function() {
    // Function to submit the request form inside the modal
    window.submitRequest = function() {
        const form = document.getElementById('requestForm');
        
        // Use browser's built-in form validation
        if (form.checkValidity()) {
            form.submit(); // Submits the form to the PHP backend
        } else {
            form.reportValidity(); // Shows validation messages
        }
    };
    
    // Function to go back to the previous page (or index.php if no history)
    window.goBack = function() {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = 'index.php'; // Fallback to homepage
        }
    };

    window.sendMessage = function() {
        alert("Message functionality is part of the request system now.");
    };
});
</script>
</body>
</html>