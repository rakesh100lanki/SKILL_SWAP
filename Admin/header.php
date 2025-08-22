<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Skill Swap Community</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .sidebar .sidebar-scrollable {
            height: 100%; 
            max-height: calc(100vh - 100px); 
            overflow-y: auto; 
            padding-right: 15px; 
            scrollbar-width: thin; 
            scrollbar-color: #888 #f1f1f1; 
        }

        .sidebar .sidebar-scrollable::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar .sidebar-scrollable::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .sidebar .sidebar-scrollable::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        .sidebar .sidebar-scrollable::-webkit-scrollbar-thumb:hover {
            background: #555;
        }


        @media (max-width: 767.98px) { 
            .sidebar {
                position: fixed; 
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1000; 
                padding: 48px 0 0;
                box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
                overflow-y: auto; 
            }
            .sidebar .sidebar-scrollable {
                max-height: none;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3 sidebar-scrollable">
                    <div class="text-center mb-4">
                        <h4 class="text-primary">Admin Panel</h4>
                        <p class="text-muted small">Skill Swap Community</p>
                    </div>

                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="https://images.pexels.com/photos/614810/pexels-photo-614810.jpeg?auto=compress&cs=tinysrgb&w=32&h=32" alt="" width="32" height="32" class="rounded-circle me-2">
                            <strong>Admin</strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
                        </ul>
                    </div>
                    <hr>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_user.php">
                                <i class="fas fa-list me-2"></i>
                                User Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_skills.php">
                                <i class="fas fa-list me-2"></i>
                                Skill Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_swap.php">
                                <i class="fas fa-exchange-alt me-2"></i>
                                Monitor Swaps
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="rating.php">
                                <i class="fas fa-star me-2"></i>
                                Ratings & Feedback
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports.php">
                                <i class="fas fa-flag me-2"></i>
                                Handle Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_tokens.php">
                                <i class="fas fa-coins me-2"></i>
                                Manage Tokens
                            </a>
                        </li>
                        <!-- <li class="nav-item"> -->
                            <!-- IP Security link -->
                            <!-- <a class="nav-link" href="Ip_security.php"> -->
                                <!-- <i class="fas fa-shield-alt me-2"></i> -->
                                <!-- IP Security -->
                            <!-- </a> -->
                        <!-- </li> -->
                        
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <?php
                    $page_title = "Dashboard";
                    if (isset($_GET['page'])) {
                        switch ($_GET['page']) {
                            case 'skills':
                                $page_title = "Skill Management";
                                break;
                            case 'swaps':
                                $page_title = "Monitor Swaps";
                                break;
                            case 'ratings':
                                $page_title = "Ratings & Feedback";
                                break;
                            case 'reports':
                                $page_title = "Handle Reports";
                                break;
                            case 'tokens':
                                $page_title = "Manage Tokens";
                                break;
                            case 'security':
                                $page_title = "IP Security";
                                break;
                            case 'users':
                                $page_title = "Manage Users";
                                break;
                            default:
                                $page_title = "Dashboard";
                                break;
                        }
                    }
                    ?>
                    <h1 class="h2" id="page-title"><?php echo $page_title; ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                        <?php if (isset($_GET['page']) && $_GET['page'] == 'skills') { ?>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSkillModal">
                                <i class="fas fa-plus me-1"></i>Add New Skill
                            </button>
                        <?php } elseif (isset($_GET['page']) && $_GET['page'] == 'tokens') { ?>
                             <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#adjustTokensModal">
                                <i class="fas fa-coins me-1"></i>Adjust Tokens
                            </button>
                        <?php } elseif (isset($_GET['page']) && $_GET['page'] == 'security') { ?>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#blockIpModal">
                                <i class="fas fa-ban me-1"></i>Block IP Address
                            </button>
                        <?php } else { ?>
                             <button type="button" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus me-1"></i>Add New
                            </button>
                        <?php } ?>
                    </div>
                </div>

                <div class="modal fade" id="addSkillModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add New Skill</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label">Skill Name</label>
                                        <input type="text" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select class="form-select" required>
                                            <option>Select Category</option>
                                            <option>Technology</option>
                                            <option>Design</option>
                                            <option>Marketing</option>
                                            <option>Business</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" rows="3"></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary">Add Skill</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="adjustTokensModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Adjust User Tokens</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label">User Email/ID</label>
                                        <input type="text" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Adjustment Type</label>
                                        <select class="form-select" required>
                                            <option>Add Tokens</option>
                                            <option>Remove Tokens</option>
                                            <option>Set Tokens</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Amount</label>
                                        <input type="number" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Reason</label>
                                        <textarea class="form-control" rows="3" required></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary">Apply Changes</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="blockIpModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Block IP Address</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label">IP Address</label>
                                        <input type="text" class="form-control" placeholder="192.168.1.1" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Reason</label>
                                        <select class="form-select" required>
                                            <option>Suspicious Activity</option>
                                            <option>Spam/Abuse</option>
                                            <option>Security Threat</option>
                                            <option>Policy Violation</option>
                                            <option>Other</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Duration</label>
                                        <select class="form-select" required>
                                            <option>Permanent</option>
                                            <option>24 Hours</option>
                                            <option>7 Days</option>
                                            <option>30 Days</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Additional Notes</label>
                                        <textarea class="form-control" rows="3"></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger">Block IP Address</button>
                            </div>
                        </div>
                    </div>
                </div>
