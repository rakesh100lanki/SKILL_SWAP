    <?php
    include '../Database/db.php';
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    // Ensure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Require logged in
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];

    // Message handling
    $status_msg = '';
    if (isset($_GET['status'])) {
        if ($_GET['status'] === 'added') $status_msg = "Skill added successfully.";
        if ($_GET['status'] === 'exists') $status_msg = "You already have that skill.";
        if ($_GET['status'] === 'error') $status_msg = "Something went wrong, try again.";
    }

    // --- Handle add-skill POST ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_skill'])) {
        $skill_name = trim($_POST['skill_name'] ?? '');
        $skill_type = trim($_POST['skill_type'] ?? '');

        // Validate input
        if ($skill_name === '' || ($skill_type !== 'offered' && $skill_type !== 'wanted')) {
            header("Location: myskills.php?status=error");
            exit();
        }

        error_log("Attempting to add skill: $skill_name, type: $skill_type for user: $user_id");

        // 1) Check if skill exists in skills table (using your actual status value 'Active')
        $stmt = $con->prepare("SELECT id FROM skills WHERE LOWER(name) = LOWER(?) AND status = 'Active' LIMIT 1");
        $stmt->bind_param("s", $skill_name);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            // Skill exists - get the ID
            $row = $res->fetch_assoc();
            $skill_id = (int)$row['id'];
            error_log("Skill exists in database. ID: $skill_id");
            $stmt->close();
        } else {
            // Skill doesn't exist - insert new skill (using your table structure)
            $stmt->close();
            $insert_skill = $con->prepare("INSERT INTO skills (name, status, created_at) VALUES (?, 'Active', NOW())");
            $insert_skill->bind_param("s", $skill_name);
            
            if ($insert_skill->execute()) {
                $skill_id = $con->insert_id;
                error_log("New skill inserted. ID: $skill_id");
                $insert_skill->close();
            } else {
                error_log("Failed to insert skill: " . $con->error);
                $insert_skill->close();
                header("Location: myskills.php?status=error");
                exit();
            }
        }

        // 2) Check if user already has this skill with same type
        $check_user_skill = $con->prepare("SELECT id FROM user_skills WHERE user_id = ? AND skill_id = ? AND skill_type = ? LIMIT 1");
        $check_user_skill->bind_param("iis", $user_id, $skill_id, $skill_type);
        $check_user_skill->execute();
        $user_skill_result = $check_user_skill->get_result();

        if ($user_skill_result && $user_skill_result->num_rows > 0) {
            error_log("User already has this skill with same type");
            $check_user_skill->close();
            header("Location: myskills.php?status=exists");
            exit();
        }
        $check_user_skill->close();

        // 3) Insert into user_skills table
        $insert_user_skill = $con->prepare("INSERT INTO user_skills (user_id, skill_id, skill_type) VALUES (?, ?, ?)");
        $insert_user_skill->bind_param("iis", $user_id, $skill_id, $skill_type);
        
        if ($insert_user_skill->execute()) {
            $user_skill_id = $con->insert_id;
            error_log("Successfully added to user_skills. User Skill ID: $user_skill_id");
            $insert_user_skill->close();
            header("Location: myskills.php?status=added");
            exit();
        } else {
            error_log("Failed to insert user_skill: " . $con->error);
            $insert_user_skill->close();
            header("Location: myskills.php?status=error");
            exit();
        }
    }

    // --- Fetch skills for datalist (using your actual status value) ---
    $skills_query = mysqli_query($con, "SELECT name FROM skills WHERE status='Active' ORDER BY name ASC");

    // --- Fetch current user's skills ---
    $user_skills_query = mysqli_query($con, "
        SELECT us.id as user_skill_id, s.id as skill_id, s.name, us.skill_type 
        FROM user_skills us
        JOIN skills s ON us.skill_id = s.id
        WHERE us.user_id = '$user_id' AND s.status = 'Active'
        ORDER BY s.name ASC
    ");

    // Debug: Check what's in the tables
    error_log("=== DEBUG INFO ===");
    error_log("User ID: " . $user_id);

    // Check skills table content
    $all_skills = mysqli_query($con, "SELECT COUNT(*) as total FROM skills WHERE status = 'Active'");
    if ($all_skills) {
        $total_skills = mysqli_fetch_assoc($all_skills)['total'];
        error_log("Active skills in skills table: " . $total_skills);
    }

    // Check user_skills table content
    $user_skills_count = mysqli_query($con, "SELECT COUNT(*) as total FROM user_skills WHERE user_id = '$user_id'");
    if ($user_skills_count) {
        $total_user_skills = mysqli_fetch_assoc($user_skills_count)['total'];
        error_log("Total skills for user in user_skills: " . $total_user_skills);
        
        // Also show what's actually in user_skills for this user
        $debug_user_skills = mysqli_query($con, "
            SELECT us.*, s.name 
            FROM user_skills us 
            JOIN skills s ON us.skill_id = s.id 
            WHERE us.user_id = '$user_id'
        ");
        if ($debug_user_skills) {
            error_log("User skills details:");
            while ($debug_row = mysqli_fetch_assoc($debug_user_skills)) {
                error_log(" - UserSkillID: {$debug_row['id']}, Skill: {$debug_row['name']}, Type: {$debug_row['skill_type']}");
            }
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SkillSwap - My Skills</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
        <link href="css/dashboard.css" rel="stylesheet">
    </head>
    <body>
        <div class="wrapper">
            <!-- Sidebar -->
            <?php include 'includes/sidebar.php'; ?>
            
            <!-- Main Content -->
            <main class="main-content">
                <!-- Top Navigation -->
                <?php include 'includes/header.php'; ?>
                
                <div class="container py-5">
                    <h2 class="mb-4">My Skills</h2>

                    <?php if ($status_msg): ?>
                        <div class="alert alert-info"><?php echo htmlspecialchars($status_msg); ?></div>
                    <?php endif; ?>

                    
                    


                    <!-- Add new skill form -->
                    <form method="POST" class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="skill_name" class="form-label">Skill Name</label>
                            <input class="form-control" list="skillsList" id="skill_name" name="skill_name" placeholder="Type or select a skill..." required>
                            <datalist id="skillsList">
                                <?php
                                if ($skills_query) {
                                    mysqli_data_seek($skills_query, 0);
                                    while ($skill = mysqli_fetch_assoc($skills_query)) {
                                        echo '<option value="'.htmlspecialchars($skill['name']).'">';
                                    }
                                }
                                ?>
                            </datalist>
                        </div>

                        <div class="col-md-4">
                            <label for="skill_type" class="form-label">Skill Type</label>
                            <select class="form-select" id="skill_type" name="skill_type" required>
                                <option value="">-- Select Type --</option>
                                <option value="offered">I can teach this</option>
                                <option value="wanted">I want to learn this</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="add_skill" class="btn btn-primary w-100">Add Skill</button>
                        </div>
                    </form>

                    <!-- User's skills table -->
                    <h4>Your Current Skills</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Skill Name</th>
                                    <th>Type</th>
                                    <th style="width:140px">Action</th>
                                </tr>
                            </thead>
                            <tbody id="userSkillsTableBody">
                                <?php if ($user_skills_query && mysqli_num_rows($user_skills_query) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($user_skills_query)): ?>
                                        <tr data-user-skill-id="<?php echo (int)$row['user_skill_id']; ?>">
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td>
                                                <?php if ($row['skill_type'] === 'offered'): ?>
                                                    <span class="badge bg-success">I can teach</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">I want to learn</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-danger btn-delete-skill" 
                                                        data-id="<?php echo (int)$row['user_skill_id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($row['name']); ?>">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            No skills added yet. Add your first skill above!
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
        // Delete skill functionality
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-delete-skill').forEach(btn => {
                btn.addEventListener('click', function () {
                    const userSkillId = this.getAttribute('data-id');
                    const skillName = this.getAttribute('data-name');
                    const row = this.closest('tr');

                    if (!confirm(`Are you sure you want to remove "${skillName}"?`)) return;

                    fetch('delete_skill.php', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'skill_id=' + encodeURIComponent(userSkillId)
                    })
                    .then(r => r.json())
                    .then(resp => {
                        if (resp.success) {
                            row.remove();
                            alert('Skill deleted successfully!');
                            location.reload(); // Refresh to see changes
                        } else {
                            alert('Delete failed: ' + resp.message);
                        }
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        alert('Network error: ' + err.message);
                    });
                });
            });
        });
        </script>
    </body>
    </html>