<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $profile_image = !empty($_SESSION['user_image']) 
        ? "images/profiles/" . $_SESSION['user_image'] 
        : "images/profiles/default-user.png";
?>


<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    
                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <img src="<?php echo $profile_image; ?>" class="rounded-circle me-2" width="32" height="32" alt="Profile">
                                <span class="d-none d-md-inline"><?php print_r($_SESSION['username']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li><a class="dropdown-item" href="#">Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>