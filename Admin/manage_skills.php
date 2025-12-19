<?php
session_start();
include_once '../Database/db.php';
include_once 'header.php';

if (!isset($con) || !$con) {
    echo "<div class='alert alert-danger' role='alert'>
            Database connection not established. Please configure your database connection.
          </div>";
    $unique_skills_data = []; 
} else {
    $sql_users = "SELECT id, name, skills, interest FROM users";
    $result_users = mysqli_query($con, $sql_users);

    $unique_skills_data = []; 

    if ($result_users && mysqli_num_rows($result_users) > 0) {
        while ($user_row = mysqli_fetch_assoc($result_users)) {
            // --- Offered Skills ---
            if (!empty($user_row['skills'])) {
                $offered_skills = array_map('trim', explode(',', $user_row['skills']));
                foreach ($offered_skills as $skill_name) {
                    if (!empty($skill_name)) {
                        // Normalize skill name (capitalize)
                        $skill_name = ucfirst(strtolower($skill_name));
                        if (!isset($unique_skills_data[$skill_name])) {
                            $unique_skills_data[$skill_name] = ['offering_count' => 0, 'seeking_count' => 0];
                        }
                        $unique_skills_data[$skill_name]['offering_count']++;
                    }
                }
            }

            // --- Seeking Skills ---
            if (!empty($user_row['interest'])) {
                $seeking_skills = array_map('trim', explode(',', $user_row['interest']));
                foreach ($seeking_skills as $skill_name) {
                    if (!empty($skill_name)) {
                        // Normalize skill name
                        $skill_name = ucfirst(strtolower($skill_name));
                        if (!isset($unique_skills_data[$skill_name])) {
                            $unique_skills_data[$skill_name] = ['offering_count' => 0, 'seeking_count' => 0];
                        }
                        $unique_skills_data[$skill_name]['seeking_count']++;
                    }
                }
            }
        }
    } else {
        echo "<p class='text-info'>No users found with skills or interests entered.</p>";
    }

    // Sort skills alphabetically
    ksort($unique_skills_data);
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div id="skills-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Skills Entered by Users</h6>
            <input type="text" id="skillSearch" class="form-control w-25" placeholder="Search skill...">
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="skillsTable">
                    <thead>
                        <tr>
                            <th>Skill Name</th>
                            <th>Users Offering</th>
                            <th>Users Seeking</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($unique_skills_data)) {
                            foreach ($unique_skills_data as $skill_name => $counts) {
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($skill_name) ?></td>
                                    <td><?= htmlspecialchars($counts['offering_count']) ?></td>
                                    <td><?= htmlspecialchars($counts['seeking_count']) ?></td>
                                    <td>
                                        <!-- Delete button -->
                                        <form method="POST" action="manage_skill_actions.php" class="d-inline">
                                            <input type="hidden" name="skill_name" value="<?= htmlspecialchars($skill_name) ?>">
                                            <button type="submit" name="delete_skill" 
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($skill_name) ?>?')">
                                                Delete
                                            </button>
                                        </form>

                                        <!-- Rename button -->
                                        <button class="btn btn-sm btn-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#renameModal" 
                                                data-skill="<?= htmlspecialchars($skill_name) ?>">
                                            Rename
                                        </button>
                                    </td>

                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="4" class="text-center">No skills have been entered by users yet.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Rename Skill Modal -->
<div class="modal fade" id="renameModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="manage_skill_actions.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Rename Skill</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="old_skill" id="oldSkillInput">
        <div class="mb-3">
          <label for="newSkillInput" class="form-label">New Skill Name</label>
          <input type="text" name="new_skill" id="newSkillInput" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="rename_skill" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>


<script src="assets/assets/js/script.js"></script>

<script>
// 🔍 Search functionality
document.getElementById("skillSearch").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll("#skillsTable tbody tr").forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>
<script>
document.querySelectorAll("[data-bs-target='#renameModal']").forEach(button => {
    button.addEventListener("click", function () {
        let skill = this.getAttribute("data-skill");
        document.getElementById("oldSkillInput").value = skill;
        document.getElementById("newSkillInput").value = skill;
    });
});
</script>

