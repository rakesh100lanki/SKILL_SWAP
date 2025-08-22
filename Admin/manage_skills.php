<?php

session_start();
include_once '../Database/db.php';
include_once 'header.php';

if (!isset($con) || !$con) {
    echo "<div class='alert alert-danger' role='alert'>Database connection not established. Please configure your database connection.</div>";
    $unique_skills_data = []; 
} else {
    $sql_users = "SELECT skills, interest FROM users";
    $result_users = mysqli_query($con, $sql_users);

    $unique_skills_data = []; 

    if ($result_users && mysqli_num_rows($result_users) > 0) {
        while ($user_row = mysqli_fetch_assoc($result_users)) {
            if (!empty($user_row['skills'])) {
                $offered_skills = array_map('trim', explode(',', $user_row['skills']));
                foreach ($offered_skills as $skill_name) {
                    if (!empty($skill_name)) {
                        if (!isset($unique_skills_data[$skill_name])) {
                            $unique_skills_data[$skill_name] = ['offering_count' => 0, 'seeking_count' => 0];
                        }
                        // $unique_skills_data[$skill_name]['offering_count']++;
                    }
                }
            }
            if (!empty($user_row['interest'])) {
                $seeking_skills = array_map('trim', explode(',', $user_row['interest']));
                foreach ($seeking_skills as $skill_name) {
                    if (!empty($skill_name)) {
                        if (!isset($unique_skills_data[$skill_name])) {
                            $unique_skills_data[$skill_name] = ['offering_count' => 0, 'seeking_count' => 0];
                        }
                        // $unique_skills_data[$skill_name]['seeking_count']++;
                    }
                }
            }
        }
    } else {
        echo "<p class='text-info'>No users found with skills or interests entered.</p>";
    }

    ksort($unique_skills_data);
}
?>

<div id="skills-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Skills Entered by Users</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Skill Name</th>
                            <th>Users Offering</th>
                            <th>Users Seeking</th>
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
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="3" class="text-center">No skills have been entered by users yet.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="assets/assets/js/script.js"></script>
