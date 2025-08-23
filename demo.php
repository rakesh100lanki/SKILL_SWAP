<?php
session_start();
include_once 'Database/db.php'; // Include your database connection
include 'includes/header.php'; // Include your header (which now uses style.css)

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
}
?>

<div class="container-fluid profile-container-wrapper">
    <div class="container py-5">
        <div class="row">
            <?php if ($profile_user) : ?>
                <!-- Profile Sidebar (Left Column) -->
                <div class="col-lg-4 mb-4">
                    <div class="profile-card bg-white rounded-4 shadow-lg p-4 sticky-top">
                        <div class="text-center">
                            <div class="profile-avatar mb-3">
                                <?php
                                // Determine profile image path
                                $profile_image_src = !empty($profile_user['image']) ? $profile_user['image'] : 'images/default-user.png';
                                ?>
                                <img src="<?php echo htmlspecialchars($profile_image_src); ?>"
                                     alt="<?php echo htmlspecialchars($profile_user['name']); ?>'s Profile" class="rounded-circle" id="profileImage">
                                <div class="online-indicator"></div> <!-- Static for now -->
                            </div>

                            <h2 class="fw-bold mb-2" id="profileName"><?php echo htmlspecialchars($profile_user['name']); ?></h2>

                            <div class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <span id="profileLocation"><?php echo htmlspecialchars($profile_user['location']); ?></span>
                            </div>

                            <div class="text-muted mb-3">
                                <i class="fas fa-calendar me-1"></i>
                                <span>Joined <span id="joinDate">
                                    <?php
                                    // Assuming 'created_at' column exists in your 'users' table
                                    // If not, you might need to add it or use a placeholder
                                    echo isset($profile_user['created_at']) ? date('F Y', strtotime($profile_user['created_at'])) : 'Unknown Date';
                                    ?>
                                </span></span>
                            </div>

                            <div class="rating-display mb-3">
                                <div class="stars" id="profileRating">
                                    <!-- Static rating for now, would be dynamic with more data -->
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                </div>
                                <span class="text-muted ms-2">(4.0/5)</span>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6">
                                    <div class="stat-item">
                                        <div class="stat-number text-primary" id="totalSwaps">--</div> <!-- Dynamic with more data -->
                                        <div class="stat-label text-muted">Total Swaps</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-item">
                                        <div class="stat-number text-success" id="completedSwaps">--</div> <!-- Dynamic with more data -->
                                        <div class="stat-label text-muted">Completed</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-lg rounded-pill" onclick="openMessageModal()">
                                    <i class="fas fa-comments me-2"></i>Start Swap Chat
                                </button>
                                <button class="btn btn-outline-secondary rounded-pill">
                                    <i class="fas fa-briefcase me-2"></i>View Portfolio <!-- Changed icon from portfolio to briefcase -->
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
                                        <?php echo nl2br(htmlspecialchars($profile_user['bio'])); ?>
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

                            <!-- Skills Tab (Detailed Breakdown) -->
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
                                    <!-- Static history items for now, as there's no backend data for this -->
                                    <div class="swap-history-item bg-light p-3 rounded-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center mb-2">
                                                    <h6 class="fw-semibold mb-0 me-3">Mike Johnson</h6>
                                                    <span class="badge bg-success">Completed</span>
                                                </div>
                                                <div class="text-muted mb-2">
                                                    <strong>Offered:</strong> Web Development &rarr;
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
                                                    <strong>Offered:</strong> Photography &rarr;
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
                                                    <strong>Offered:</strong> UI/UX Design &rarr;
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
</div>

<!-- Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="messageModalLabel">Message <?php echo htmlspecialchars($profile_user['first_name'] ?? 'User'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="messageForm">
                    <div class="mb-3">
                        <textarea class="form-control rounded-3" rows="4"
                                  placeholder="Hi! I'm interested in swapping skills with you..."
                                  id="messageText"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill" onclick="sendMessage()">
                    <i class="fas fa-paper-plane me-2"></i>Send Message
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Include profile-specific JS -->
<script src="js/profile.js"></script>