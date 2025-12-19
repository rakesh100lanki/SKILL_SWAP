<?php
session_start();
include '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get search parameters
$search_query = $_GET['search'] ?? '';
$skill_type = $_GET['type'] ?? 'all';
$location = $_GET['location'] ?? '';
$sort_by = $_GET['sort'] ?? 'recent';

// Build query
$where_conditions = ["u.id != $user_id"];
$params = [];
$types = '';

if (!empty($search_query)) {
    $where_conditions[] = "(s.name LIKE ? OR u.name LIKE ? OR u.bio LIKE ?)";
    $search_term = "%$search_query%";
    $params = array_merge($params, [$search_term, $search_term, $search_term]);
    $types .= 'sss'; // Three string parameters
}

if (!empty($location)) {
    $where_conditions[] = "u.location LIKE ?";
    $params[] = "%$location%";
    $types .= 's'; // One string parameter
}

// Skill type filter
if ($skill_type === 'offered') {
    $where_conditions[] = "us.skill_type = 'offered'";
} elseif ($skill_type === 'wanted') {
    $where_conditions[] = "us.skill_type = 'wanted'";
}

$where_clause = implode(' AND ', $where_conditions);

// Sorting
$order_by = "ORDER BY ";
switch ($sort_by) {
    case 'rating':
        $order_by .= "u.avg_rating DESC";
        break;
    case 'swaps':
        $order_by .= "u.completed_swaps DESC";
        break;
    case 'name':
        $order_by .= "u.name ASC";
        break;
    default:
        $order_by .= "u.created_at DESC";
}

// Build the SQL query
$sql = "
    SELECT 
        u.id as user_id,
        u.name,
        u.image,
        u.location,
        u.bio,
        u.avg_rating,
        u.completed_swaps,
        s.name as skill_name,
        us.skill_type,
        GROUP_CONCAT(DISTINCT s.name) as all_skills,
        GROUP_CONCAT(DISTINCT CASE WHEN us.skill_type = 'offered' THEN s.name END) as offered_skills,
        GROUP_CONCAT(DISTINCT CASE WHEN us.skill_type = 'wanted' THEN s.name END) as wanted_skills
    FROM users u
    JOIN user_skills us ON u.id = us.user_id
    JOIN skills s ON us.skill_id = s.id
    WHERE $where_clause
    GROUP BY u.id
    $order_by
    LIMIT 50
";

// Use prepared statement
$stmt = $con->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$skills_query = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
     <style>
        .skill-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
        }
        .skill-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .skill-badge {
            font-size: 0.8em;
            margin: 2px;
        }
        .offered-skill {
            background: linear-gradient(45deg, #28a745, #20c997);
        }
        .wanted-skill {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
        }
        .filter-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #007bff;
        }
        .rating-stars {
            color: #ffc107;
        }
       

    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <?php include 'includes/header.php'; ?>
            <!-- Main Content -->
             <div class="container-fluid p-4">
                <!-- Header -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h1 class="h2 mb-2">Find Skills</h1>
                        <p class="text-muted">Discover people to swap skills with in your community</p>
                    </div>
                </div>

                <!-- Search & Filters -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="filter-section">
                            <form method="GET" class="row g-3">
                                <!-- Search -->
                                <div class="col-md-4">
                                    <label class="form-label">Search Skills or People</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" name="search" class="form-control" 
                                               placeholder="e.g., Python, Design, John..." 
                                               value="<?php echo htmlspecialchars($search_query); ?>">
                                    </div>
                                </div>

                                <!-- Skill Type -->
                                <div class="col-md-3">
                                    <label class="form-label">Skill Type</label>
                                    <select name="type" class="form-select">
                                        <option value="all" <?php echo $skill_type === 'all' ? 'selected' : ''; ?>>All Skills</option>
                                        <option value="offered" <?php echo $skill_type === 'offered' ? 'selected' : ''; ?>>Skills Offered</option>
                                        <option value="wanted" <?php echo $skill_type === 'wanted' ? 'selected' : ''; ?>>Skills Wanted</option>
                                    </select>
                                </div>

                                <!-- Location -->
                                <div class="col-md-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" 
                                           placeholder="City or area..." 
                                           value="<?php echo htmlspecialchars($location); ?>">
                                </div>

                                <!-- Sort -->
                                <div class="col-md-2">
                                    <label class="form-label">Sort By</label>
                                    <select name="sort" class="form-select">
                                        <option value="recent" <?php echo $sort_by === 'recent' ? 'selected' : ''; ?>>Most Recent</option>
                                        <option value="rating" <?php echo $sort_by === 'rating' ? 'selected' : ''; ?>>Highest Rated</option>
                                        <option value="swaps" <?php echo $sort_by === 'swaps' ? 'selected' : ''; ?>>Most Swaps</option>
                                        <option value="name" <?php echo $sort_by === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                                    </select>
                                </div>

                                <!-- Buttons -->
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-funnel"></i> Apply Filters
                                    </button>
                                    <a href="search.php" class="btn btn-outline-secondary">Clear All</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Results -->
                <div class="row">
                    <?php if (mysqli_num_rows($skills_query) > 0): ?>
                        <?php while ($user = mysqli_fetch_assoc($skills_query)): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card skill-card h-100">
                                    <div class="card-body">
                                        <!-- User Header -->
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="images/profiles/<?php echo htmlspecialchars($user['image'] ?? 'default-user.png'); ?>" 
                                                 alt="<?php echo htmlspecialchars($user['name']); ?>" 
                                                 class="user-avatar me-3">
                                            <div>
                                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($user['name']); ?></h5>
                                                <div class="text-muted small">
                                                    <i class="bi bi-geo-alt"></i>
                                                    <?php echo htmlspecialchars($user['location'] ?? 'Not specified'); ?>
                                                </div>
                                                <div class="rating-stars small">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="bi bi-star<?php echo $i <= ($user['avg_rating'] ?? 0) ? '-fill' : ''; ?>"></i>
                                                    <?php endfor; ?>
                                                    <span class="text-muted ms-1">(<?php echo $user['completed_swaps'] ?? 0; ?> swaps)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Bio -->
                                        <?php if (!empty($user['bio'])): ?>
                                            <p class="card-text text-muted small mb-3">
                                                <?php echo htmlspecialchars(substr($user['bio'], 0, 100)); ?>
                                                <?php echo strlen($user['bio']) > 100 ? '...' : ''; ?>
                                            </p>
                                        <?php endif; ?>

                                        <!-- Skills Offered -->
                                        <?php if (!empty($user['offered_skills'])): ?>
                                            <div class="mb-2">
                                                <strong class="text-success small">Offers:</strong><br>
                                                <?php 
                                                $offered_skills = explode(',', $user['offered_skills']);
                                                foreach ($offered_skills as $skill): 
                                                    if (!empty(trim($skill))):
                                                ?>
                                                    <span class="badge offered-skill skill-badge"><?php echo htmlspecialchars(trim($skill)); ?></span>
                                                <?php 
                                                    endif;
                                                endforeach; 
                                                ?>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Skills Wanted -->
                                        <?php if (!empty($user['wanted_skills'])): ?>
                                            <div class="mb-3">
                                                <strong class="text-warning small">Wants:</strong><br>
                                                <?php 
                                                $wanted_skills = explode(',', $user['wanted_skills']);
                                                foreach ($wanted_skills as $skill): 
                                                    if (!empty(trim($skill))):
                                                ?>
                                                    <span class="badge wanted-skill skill-badge"><?php echo htmlspecialchars(trim($skill)); ?></span>
                                                <?php 
                                                    endif;
                                                endforeach; 
                                                ?>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Action Button -->
                                        <div class="d-grid">
                                            <a href="profile.php?user_id=<?php echo $user['user_id']; ?>">
                                                <i class="bi bi-eye"></i> View Profile
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-search display-1 text-muted mb-4"></i>
                            <h4 class="text-muted">No skills found</h4>
                            <p class="text-muted mb-4">Try adjusting your search criteria or browse all users.</p>
                            <a href="search.php" class="btn btn-primary">Show All Users</a>
                        </div>
                    <?php endif; ?>
                </div>
            
    
    </div>

    <!-- Skill Matches Section -->
<div class="row mb-4">
    <div class="col-12">
        <h4>Skill Matches For You</h4>
        <div class="row">
            <?php
            // Fixed matches query
            $matches_sql = "
                SELECT DISTINCT u.id as user_id, u.name, u.image, 
                    GROUP_CONCAT(DISTINCT s_offered.name) as they_offer,
                    GROUP_CONCAT(DISTINCT s_wanted.name) as they_want
                FROM users u
                
                /* 1. Join to find *other users* who offer a skill *you* want (The Match Logic) */
                JOIN user_skills us_offered ON u.id = us_offered.user_id AND us_offered.skill_type = 'offered'
                JOIN skills s_offered ON us_offered.skill_id = s_offered.id
                JOIN user_skills my_wanted ON s_offered.id = my_wanted.skill_id 
                    AND my_wanted.user_id = ? AND my_wanted.skill_type = 'wanted'
                    
                /* 2. LEFT JOIN to find *all* skills the *other user* wants (The Display Field) */
                LEFT JOIN user_skills us_wanted ON u.id = us_wanted.user_id AND us_wanted.skill_type = 'wanted'
                LEFT JOIN skills s_wanted ON us_wanted.skill_id = s_wanted.id
                
                WHERE u.id != ?
                GROUP BY u.id
                LIMIT 6
            ";
            
            $matches_stmt = $con->prepare($matches_sql);
            $matches_stmt->bind_param("ii", $user_id, $user_id);
            $matches_stmt->execute();
            $matches_query = $matches_stmt->get_result();
            
            if ($matches_query && mysqli_num_rows($matches_query) > 0): 
                while ($match = mysqli_fetch_assoc($matches_query)): 
            ?>
                <div class="col-md-4 mb-3">
                    <div class="card match-card">
                        <div class="card-body text-center">
                            <img src="images/profiles/<?php echo htmlspecialchars($match['image'] ?? 'default-user.png'); ?>" 
                                 class="rounded-circle mb-2" width="60" height="60"
                                 alt="<?php echo htmlspecialchars($match['name']); ?>">
                            <h6><?php echo htmlspecialchars($match['name']); ?></h6>
                            <?php if (!empty($match['they_offer'])): ?>
                                <small class="text-success">They offer: <?php echo htmlspecialchars(substr($match['they_offer'], 0, 30)); ?></small><br>
                            <?php endif; ?>
                            <?php if (!empty($match['they_want'])): ?>
                                <small class="text-warning">They want: <?php echo htmlspecialchars(substr($match['they_want'], 0, 30)); ?></small>
                            <?php endif; ?>
                            <div class="mt-2">
                                <a href="profile.php?user_id=<?php echo $match['user_id']; ?>" 
                                   class="btn btn-sm btn-primary">Connect</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile; 
            else: 
            ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No skill matches found yet. Try broadening your search!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
            </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>