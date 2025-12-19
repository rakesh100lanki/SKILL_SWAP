<?php
include_once 'header.php'; 
include_once '../Database/db.php';
// Fetch recent ratings with user names
$query = mysqli_query($con, "
    SELECT r.*, 
           u1.name AS rater_name, 
           u2.name AS rated_user_name
    FROM ratings r
    JOIN users u1 ON r.rater_id = u1.id
    JOIN users u2 ON r.rated_user_id = u2.id
    ORDER BY r.created_at DESC
    LIMIT 5
");

// Fetch rating statistics
$stats = mysqli_query($con, "
    SELECT rating, COUNT(*) as count 
    FROM ratings 
    GROUP BY rating
");

$total = mysqli_query($con, "SELECT COUNT(*) as total FROM ratings");
$total = mysqli_fetch_assoc($total)['total'];

$rating_stats = [1=>0,2=>0,3=>0,4=>0,5=>0];
while ($row = mysqli_fetch_assoc($stats)) {
    $rating_stats[$row['rating']] = $row['count'];
}


?>
<div id="ratings-section" class="content-section">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Ratings & Feedback</h6>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($query) > 0) { 
                        while ($row = mysqli_fetch_assoc($query)) {
                            // Make stars
                            $stars = str_repeat("★", $row['rating']) . str_repeat("☆", 5 - $row['rating']);
                    ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong><?= htmlspecialchars($row['rated_user_name']); ?></strong>
                                <div>
                                    <span class="text-warning"><?= $stars; ?></span>
                                    <small class="text-muted"><?= number_format($row['rating'],1); ?></small>
                                </div>
                            </div>
                            <p class="text-muted small"><?= htmlspecialchars($row['feedback']); ?></p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">From: <?= htmlspecialchars($row['rater_name']); ?></small>
                                <small class="text-muted"><?= date("Y-m-d", strtotime($row['created_at'])); ?></small>
                            </div>
                            <hr>
                        </div>
                    <?php } 
                    } else { ?>
                        <p class="text-muted">No ratings yet.</p>
                    <?php } ?>
                </div>

            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rating Statistics</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($rating_stats as $stars => $count) { 
                        $percent = ($total > 0) ? round(($count / $total) * 100) : 0;
                        $color = ($stars == 5) ? "bg-success" : (($stars == 4) ? "bg-info" : (($stars == 3) ? "bg-warning" : (($stars == 2) ? "bg-danger" : "bg-dark")));
                    ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span><?= $stars; ?> Stars</span>
                                <span><?= $percent; ?>%</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar <?= $color; ?>" style="width: <?= $percent; ?>%"></div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
