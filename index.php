<?php
session_start();
?>

<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Skill Swap Community</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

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
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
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
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2 px-3" href="User/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary ms-2 px-3" href="User/register.php">Join Now</a>
                    </li>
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
                        <a href="register.html" class="btn btn-light btn-lg px-4">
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
</body>
</html>