<?php
session_start();
include_once '../Database/db.php';

// ✅ Delete Skill
if (isset($_POST['delete_skill'])) {
    $skill = mysqli_real_escape_string($con, $_POST['skill_name']);

    // Remove skill from `users.skills` and `users.interest`
    mysqli_query($con, "UPDATE users 
                        SET skills = TRIM(BOTH ',' FROM REPLACE(REPLACE(skills, '$skill', ''), ',,', ',')) 
                        WHERE skills LIKE '%$skill%'");
    mysqli_query($con, "UPDATE users 
                        SET interest = TRIM(BOTH ',' FROM REPLACE(REPLACE(interest, '$skill', ''), ',,', ',')) 
                        WHERE interest LIKE '%$skill%'");

    $_SESSION['success'] = "Skill '$skill' deleted successfully!";
    header("Location: manage_skills.php");
    exit();
}

// ✅ Rename Skill
if (isset($_POST['rename_skill'])) {
    $old_skill = mysqli_real_escape_string($con, $_POST['old_skill']);
    $new_skill = mysqli_real_escape_string($con, $_POST['new_skill']);

    // Replace in both skills & interest
    mysqli_query($con, "UPDATE users 
                        SET skills = REPLACE(skills, '$old_skill', '$new_skill') 
                        WHERE skills LIKE '%$old_skill%'");
    mysqli_query($con, "UPDATE users 
                        SET interest = REPLACE(interest, '$old_skill', '$new_skill') 
                        WHERE interest LIKE '%$old_skill%'");

    $_SESSION['success'] = "Skill '$old_skill' renamed to '$new_skill' successfully!";
    header("Location: manage_skills.php");
    exit();
}
?>
