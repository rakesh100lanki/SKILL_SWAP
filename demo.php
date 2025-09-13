<nav id="sidebar" class="sidebar">
    <div class="sidebar-content">
        <div class="sidebar-brand">
            <h4><i class="bi bi-arrow-left-right"></i> SkillSwap</h4>
        </div>

        <ul class="sidebar-nav">
            <?php
            // Get the current page filename
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="profile.php">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'myskills.php') ? 'active' : ''; ?>" href="myskills.php">
                    <i class="bi bi-lightbulb"></i> My Skills
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'requests.php') ? 'active' : ''; ?>" href="requests.php">
                    <i class="bi bi-arrow-repeat"></i> Requests
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'message.php') ? 'active' : ''; ?>" href="message.php">
                    <i class="bi bi-chat-dots"></i> Messages
                    <span class="badge bg-danger">3</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'search.php') ? 'active' : ''; ?>" href="search.php">
                    <i class="bi bi-search"></i> Find Skills
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'notifications.php') ? 'active' : ''; ?>" href="notifications.php">
                    <i class="bi bi-bell"></i> Notifications
                    <span class="badge bg-warning">5</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>" href="settings.php">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <a href="logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>