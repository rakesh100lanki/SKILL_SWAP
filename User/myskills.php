<?php
include '../Database/db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$message = "";

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $skill_name = mysqli_real_escape_string($con, $_POST['skill_name']);
    $skill_type = mysqli_real_escape_string($con, $_POST['skill_type']); // e.g., offered / wanted

    // Check if skill already exists in skills table
    $skill_check = mysqli_query($con, "SELECT id FROM skills WHERE name = '$skill_name' LIMIT 1");
    if (mysqli_num_rows($skill_check) > 0) {
        $skill_id = mysqli_fetch_assoc($skill_check)['id'];
    } else {
        // Insert new skill into skills table
        mysqli_query($con, "INSERT INTO skills (name, category_id, created_at) VALUES ('$skill_name', NULL, NOW())");
        $skill_id = mysqli_insert_id($con);
    }

    // Now insert into user_skills
    mysqli_query($con, "INSERT INTO user_skills (user_id, skill_id, skill_type) VALUES ('$user_id', '$skill_id', '$skill_type')");
}


// ✅ Fetch all skills from skills table
$skills_query = mysqli_query($con, "SELECT * FROM skills WHERE status='active' ORDER BY name ASC");

// ✅ Fetch current user's skills
$user_skills_query = mysqli_query($con, "
    SELECT us.id, s.name, us.skill_type 
    FROM user_skills us
    JOIN skills s ON us.skill_id = s.id
    WHERE us.user_id = '$user_id'
");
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

        <!-- ✅ Show messages -->
        <?php if (!empty($message)) echo $message; ?>

        <!-- ✅ Add new skill form -->
        <form method="POST" class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="skill_name" class="form-label">Add Skill</label>
                <input class="form-control" list="skillsList" id="skill_name" name="skill_name" placeholder="Type or select a skill..." required>
                <datalist id="skillsList">
                    <?php while ($skill = mysqli_fetch_assoc($skills_query)) { ?>
                        <option value="<?php echo htmlspecialchars($skill['name']); ?>">
                    <?php } ?>
                </datalist>
            </div>



            <div class="col-md-4">
                <label for="skill_type" class="form-label">Skill Type</label>
                <select class="form-select" id="skill_type" name="skill_type" required>
                    <option value="">-- Select Type --</option>
                    <option value="offered">Offered</option>
                    <option value="wanted">Wanted</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" name="add_skill" class="btn btn-primary w-100">Add</button>
            </div>
        </form>

        <!-- ✅ Show user’s skills -->
        <h4>Your Current Skills</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Type</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($user_skills_query) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($user_skills_query)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <?php if ($row['skill_type'] === 'offered') { ?>
                                    <span class="badge bg-success">Offered</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning">Wanted</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="myskill.php?sk=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this skill?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr><td colspan="3" class="text-center">No skills added yet.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
    <script>
          // My Skills module functions
    function addSkill(event) {
      event.preventDefault();
      const input = document.getElementById('newSkillInput');
      const skill = input.value.trim();
      if (!skill) {
        alert('Please enter a skill name.');
        return false;
      }
      const list = document.getElementById('mySkillsList');
      // Check for duplicates
      const existingSkills = Array.from(list.children).map(li => li.firstChild.textContent.trim().toLowerCase());
      if (existingSkills.includes(skill.toLowerCase())) {
        alert('This skill is already in your list.');
        input.value = '';
        return false;
      }
      const li = document.createElement('li');
      li.className = 'list-group-item d-flex justify-content-between align-items-center';
      li.textContent = skill;
      const btn = document.createElement('button');
      btn.className = 'btn btn-sm btn-danger';
      btn.setAttribute('aria-label', `Remove ${skill} skill`);
      btn.innerHTML = '<i class="fas fa-trash-alt"></i>';
      btn.onclick = function () {
        removeSkill(btn);
      };
      li.appendChild(btn);
      list.appendChild(li);
      input.value = '';
      // Here you would send AJAX to backend to save the new skill
      return false;
    }

    function removeSkill(button) {
      if (confirm('Are you sure you want to remove this skill?')) {
        const li = button.closest('li');
        if (li) {
          li.remove();
          // Here you would send AJAX to backend to remove the skill
        }
      }
    }
    </script>
</body>
</html>