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
$skill_type = $_GET['type'] ?? 'all'; // offered, wanted, all
$location = $_GET['location'] ?? '';
$sort_by = $_GET['sort'] ?? 'recent';

// Build query
$where_conditions = ["u.id != $user_id"]; // Exclude current user
$params = [];

if (!empty($search_query)) {
    $where_conditions[] = "(s.name LIKE ? OR u.name LIKE ? OR u.bio LIKE ?)";
    $search_term = "%$search_query%";
    $params = array_merge($params, [$search_term, $search_term, $search_term]);
}

if (!empty($location)) {
    $where_conditions[] = "u.location LIKE ?";
    $params[] = "%$location%";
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

$skills_query = mysqli_query($con, "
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
    GROUP BY u.id, u.name, u.image, u.location, u.bio, u.avg_rating, u.completed_swaps
    $order_by
    LIMIT 50
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Skills - SkillSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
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
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="main-content">
            <?php include 'includes/header.php'; ?>
            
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
                                    <a href="find_skills.php" class="btn btn-outline-secondary">Clear All</a>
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
                                            <a href="profile.php?user_id=<?php echo $user['user_id']; ?>" 
                                               class="btn btn-outline-primary btn-sm">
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
                            <a href="find_skills.php" class="btn btn-primary">Show All Users</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>