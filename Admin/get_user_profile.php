<?php
include_once '../Database/db.php';

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Fetch user details
    $user = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT id, name, email, bio, location, created_at 
        FROM users WHERE id = $user_id
    "));

    // Fetch skills
    $skills = mysqli_query($con, "
        SELECT s.name, us.skill_type 
        FROM user_skills us 
        JOIN skills s ON us.skill_id = s.id
        WHERE us.user_id = $user_id
    ");

    // Fetch tokens
    $tokens = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT SUM(balance) as amount FROM tokens WHERE user_id = $user_id
    "));

    // Fetch rating
    $rating = mysqli_fetch_assoc(mysqli_query($con, "
        SELECT AVG(rating) as avg_rating, COUNT(*) as total_ratings 
        FROM ratings WHERE rated_user_id = $user_id
    "));

    ?>
    <h5><?= htmlspecialchars($user['name']) ?></h5>
    <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
    <p><b>Location:</b> <?= htmlspecialchars($user['location']) ?></p>
    <p><b>Bio:</b> <?= nl2br(htmlspecialchars($user['bio'])) ?></p>
    <p><b>Joined:</b> <?= date("d M Y", strtotime($user['created_at'])) ?></p>
    <hr>
    <p><b>Tokens:</b> <?= $tokens['balance'] ?? 0 ?></p>
    <p><b>Rating:</b> <?= round($rating['avg_rating'], 1) ?>/5 (<?= $rating['total_ratings'] ?> reviews)</p>
    <hr>
    <h6>Skills</h6>
    <ul>
        <?php while($skill = mysqli_fetch_assoc($skills)) { ?>
            <li><?= $skill['name'] ?> - <span class="badge bg-<?= $skill['skill_type']=='offered'?'success':'warning' ?>">
                <?= ucfirst($skill['skill_type']) ?>
            </span></li>
        <?php } ?>
    </ul>
<?php
}
?>
