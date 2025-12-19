<?php
session_start();
include_once 'Database/db.php';

 // Define pagination variables
    $limit = 8; // Number of users to show per page
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Fetch total number of users for pagination
    $total_users_query = mysqli_query($con, "SELECT COUNT(*) AS total FROM users");
    $total_users_row = mysqli_fetch_assoc($total_users_query);
    $total_users = $total_users_row['total'];
    $total_pages = ceil($total_users / $limit);

    // Fetch users with skills, ordered by most recently registered

    if (!isset($_SESSION['user_id'])) {
        $user_id = null; // or redirect to login
    } else {
        $user_id = $_SESSION['user_id'];
    }

    $users_query = mysqli_query($con, "
    SELECT * FROM users 
    WHERE id != '$user_id' 
    AND status = 'active'
    ORDER BY id DESC LIMIT $limit OFFSET $offset
");

?>

<!-- index.php -->


  <!-- Navbar 
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">SkillSwap</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
  <?php if (isset($_SESSION['check_login'])): ?>
    <li class="nav-item">
      <a class="nav-link" href="#">Welcome, <?php echo $_SESSION['username']; ?></a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="logout.php">Logout</a>
    </li>
  <?php else: ?>
    <li class="nav-item"><a class="nav-link" href="User/login.php">Login</a></li>
    <li class="nav-item"><a class="nav-link" href="User/register.php">Register</a></li>
  <?php endif; ?>
</ul>
      </div>
    </div>
  </nav>

  <section class="bg-light py-5 text-center">
    <div class="container">
      <h1 class="display-5 fw-bold">Learn. Teach. Grow.</h1>
      <p class="lead">A platform where people exchange skills and knowledge through live interaction.</p>
      <a href="register.php" class="btn btn-primary btn-lg">Join Now</a>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <h2 class="mb-4 text-center">About SkillSwap</h2>
      <p>
        SkillSwap is a peer-to-peer learning platform where users can share skills and gain new ones.
        You can teach what you know and learn what you don't — using tokens to swap sessions.
        Whether it's programming, cooking, design, or language learning — there's a place for everyone.
      </p>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2025 SkillSwap Community. All rights reserved.</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap - Learn & Share Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .profile-img {
            width: 120px;        /* fixed width */
            height: 120px;       /* fixed height */
            object-fit: cover;   /* crop & center image instead of stretching */
            border-radius: 50%;  /* always circle */
            border: 2px solid #ddd; /* optional nice border */
        }
    </style>
</head>
<body>
  <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-exchange-alt me-2"></i>SkillSwap
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#how-it-works">How It Works</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#skills">Skills</a>
                </li>

                <?php if (isset($_SESSION['check_login'])): ?>
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <?php
                            // Show user profile image if exists, otherwise default
                            $profile_image = !empty($_SESSION['user_image']) ? "User/images/profiles/" . $_SESSION['user_image'] : "User/images/profiles/default-user.png";
                            ?>
                            <img src="<?php echo $profile_image; ?>" class="rounded-circle me-2" width="32" height="32" alt="Profile">
                            <span><?php echo $_SESSION['username']; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="User/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="User/myprofile.php"><i class="bi bi-person me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="User/notifications.php"><i class="bi bi-chat-dots me-2"></i>notifications</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="User/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Login/Register Buttons -->
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-dark ms-2 px-3" href="User/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-light ms-2 px-3" href="User/register.php">Join Now</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>



    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-white mb-4">
                        Learn New Skills, Share Your Expertise
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        Connect with talented individuals worldwide. Teach what you know, learn what you need. 
                        Join our community of skill enthusiasts and grow together.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="User/register.php" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-rocket me-2"></i>Get Started
                        </a>
                        <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-play me-2"></i>Learn More
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-animation">
                        <div class="skill-cards">
                            <div class="floating-card card-1">
                                <i class="fab fa-js-square"></i>
                                <span>JavaScript</span>
                            </div>
                            <div class="floating-card card-2">
                                <i class="fas fa-palette"></i>
                                <span>Design</span>
                            </div>
                            <div class="floating-card card-3">
                                <i class="fas fa-camera"></i>
                                <span>Photography</span>
                            </div>
                            <div class="floating-card card-4">
                                <i class="fas fa-language"></i>
                                <span>Languages</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="display-5 fw-bold">Why Choose SkillSwap?</h2>
                    <p class="lead text-muted">Discover the perfect platform for skill exchange and learning</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-users fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Global Community</h5>
                            <p class="card-text text-muted">Connect with learners and experts from around the world</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-exchange-alt fa-3x text-success"></i>
                            </div>
                            <h5 class="card-title">Skill Exchange</h5>
                            <p class="card-text text-muted">Trade your skills for new ones without spending money</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-star fa-3x text-warning"></i>
                            </div>
                            <h5 class="card-title">Quality Learning</h5>
                            <p class="card-text text-muted">Learn from verified experts with proven track records</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="display-5 fw-bold">How It Works</h2>
                    <p class="lead text-muted">Simple steps to start your skill journey</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="step-number mb-3">1</div>
                        <h5>Sign Up</h5>
                        <p class="text-muted">Create your account and profile</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="step-number mb-3">2</div>
                        <h5>Add Skills</h5>
                        <p class="text-muted">List skills you can teach</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="step-number mb-3">3</div>
                        <h5>Find Matches</h5>
                        <p class="text-muted">Discover learning opportunities</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="step-number mb-3">4</div>
                        <h5>Start Learning</h5>
                        <p class="text-muted">Begin your skill exchange journey</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Users Section -->
     <section id="featured-users" class="py-5">
        <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold poppins-font">Featured Community Members</h2>
                <p class="lead text-muted">Meet our amazing members and the skills they offer</p>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php if (mysqli_num_rows($users_query) > 0) : ?>
                <?php while ($user = mysqli_fetch_assoc($users_query)) : ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="user-card">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="user-avatar mb-3">
                                        <?php
                                        if (!empty($user['image'])) {
                                            $profile_image = "User/images/profiles/" . $user['image'];
                                        } else {
                                            $profile_image = "User/images/profiles/default-user.png";
                                        }
                                        ?>
                                        <img src="<?php echo $profile_image; ?>" alt="<?php echo $user['name']; ?>'s Profile" class="img-fluid rounded-circle profile-img">
                                    </div>
                                    <h5 class="card-title poppins-font"><?php echo htmlspecialchars($user['name']); ?></h5>
                                    <p class="card-text text-muted small"><?php echo htmlspecialchars($user['bio']); ?></p>
                                    <div class="skills-tags mb-3">
                                        <?php 
                                        $skills_array = explode(',', $user['skills']);
                                        foreach ($skills_array as $skill) :
                                            $trimmed_skill = trim($skill);
                                            if (!empty($trimmed_skill)) :
                                        ?>
                                                <span class="badge bg-primary me-1"><?php echo htmlspecialchars($trimmed_skill); ?></span>
                                        <?php 
                                            endif;
                                        endforeach;
                                        ?>
                                    </div>
                                    <?php if (isset($_SESSION['user_id'])) : ?>
    <a href="User/profile.php?user_id=<?php echo $user['id']; ?>" 
       class="btn btn-sm btn-outline-success swap-btn">
        Swap Now
    </a>
<?php else : ?>
    <a href="User/login.php" 
       class="btn btn-sm btn-outline-primary swap-btn" 
       data-bs-toggle="tooltip" 
       title="You must log in to swap skills.">
        Swap Now
    </a>
<?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="lead">No users found. Be the first to join!</p>
                    <a href="register.php" class="btn btn-primary mt-3">Register Now</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php if ($total_pages > 1) : ?>
    <div class="d-flex justify-content-center mt-5">
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                </li>
                <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                </li>
            </ul>
        </nav>
    </div>
<?php endif; ?>

    <!-- Popular Skills Section -->
    <section id="skills" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="display-5 fw-bold">Popular Skills</h2>
                    <p class="lead text-muted">Explore trending skills in our community</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="skill-badge">
                        <i class="fab fa-js-square"></i>
                        <span>JavaScript</span>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="skill-badge">
                        <i class="fab fa-python"></i>
                        <span>Python</span>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="skill-badge">
                        <i class="fas fa-palette"></i>
                        <span>Design</span>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="skill-badge">
                        <i class="fas fa-camera"></i>
                        <span>Photography</span>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="skill-badge">
                        <i class="fas fa-language"></i>
                        <span>Languages</span>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="skill-badge">
                        <i class="fas fa-music"></i>
                        <span>Music</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>SkillSwap</h5>
                    <p class="text-muted">Connecting learners and experts worldwide</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted">&copy; 2025 SkillSwap. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>