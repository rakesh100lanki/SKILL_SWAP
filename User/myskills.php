<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Skills - SkillSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html">
                <i class="fas fa-exchange-alt me-2"></i>
                <span class="brand-text">SkillSwap</span>
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <img src="https://images.pexels.com/photos/1102341/pexels-photo-1102341.jpeg?auto=compress&cs=tinysrgb&w=50" alt="Profile" class="rounded-circle me-2" width="32" height="32">
                        <span>Sarah Johnson</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="dashboard.html"><i class="fas fa-home me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-4 sidebar">
                <div class="sidebar-content">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.html">
                                <i class="fas fa-home me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="myskill.html">
                                <i class="fas fa-star me-2"></i>My Skills
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#learning">
                                <i class="fas fa-book-open me-2"></i>Learning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#teaching">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Teaching
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#messages">
                                <i class="fas fa-envelope me-2"></i>Messages
                                <span class="badge bg-primary ms-auto">3</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#calendar">
                                <i class="fas fa-calendar me-2"></i>Calendar
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-9 col-md-8 main-content">
                <div class="dashboard-header">
                    <h1>My Skills</h1>
                    <p>Manage the skills you are offering to the community.</p>
                </div>
                <div class="row g-4 mb-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">My Listed Skills</h5>
                                <a href="add-skill.html" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add New Skill
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-lg-6">
                                        <div class="card h-100">
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title">Basic Excel Functions</h6>
                                                <p class="card-text text-muted mb-2">Category: Business & Productivity</p>
                                                <p class="card-text">Can teach fundamental Excel functions like VLOOKUP, pivot tables, and data entry best practices.</p>
                                                <div class="mt-auto pt-2 text-end">
                                                    <button class="btn btn-sm btn-outline-secondary me-2">Edit</button>
                                                    <button class="btn btn-sm btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="card h-100">
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title">Introduction to C++</h6>
                                                <p class="card-text text-muted mb-2">Category: Programming</p>
                                                <p class="card-text">A beginner-friendly session on C++, covering syntax, data types, and basic control structures.</p>
                                                <div class="mt-auto pt-2 text-end">
                                                    <button class="btn btn-sm btn-outline-secondary me-2">Edit</button>
                                                    <button class="btn btn-sm btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="card h-100">
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title">Digital Art with Procreate</h6>
                                                <p class="card-text text-muted mb-2">Category: Arts & Crafts</p>
                                                <p class="card-text">Learn to use brushes, layers, and basic animation tools in the Procreate app.</p>
                                                <div class="mt-auto pt-2 text-end">
                                                    <button class="btn btn-sm btn-outline-secondary me-2">Edit</button>
                                                    <button class="btn btn-sm btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 d-none" id="no-skills-message">
                                        <div class="alert alert-info text-center">
                                            You have not listed any skills yet. <a href="add-skill.html">Add your first skill!</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>