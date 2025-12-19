<?php
  session_start();
  include_once '../Database/db.php';
  if(!isset($_SESSION['admin_id']))
	{
		header('location:index.php');  
	}
  echo "<script>console.log('Session admin_id = " . ($_SESSION['admin_id'] ?? 'NOT SET') . "');</script>";

?>
<?php
include_once 'header.php';

$totalusers = mysqli_query($con, "SELECT COUNT(*) as total FROM users");
$total_users = mysqli_fetch_assoc($totalusers)['total'];

$skill_query = mysqli_query($con, "SELECT 
    SUM(
        CASE WHEN TRIM(skills) != '' THEN 1 ELSE 0 END +
        CASE WHEN TRIM(interest) != '' THEN 1 ELSE 0 END
    ) AS total_skills 
FROM users");

$total_skills = mysqli_fetch_assoc($skill_query)['total_skills'];



?>

        <div id="dashboard-section" class="content-section">
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class=" font-weight-bold text-primary text-uppercase mb-1">Total Users</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_users; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Swaps</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Skills</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_skills; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-list fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Reports</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-flag fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Swap Activities</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Skill Requested</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    // Fetch recent swap activities (limit 10 latest)
                                    $recent_query = mysqli_query($con, "
                                        SELECT r.*, 
                                            u1.name AS sender_name, 
                                            u2.name AS receiver_name
                                        FROM requests r
                                        JOIN users u1 ON r.sender_id = u1.id
                                        JOIN users u2 ON r.receiver_id = u2.id
                                        ORDER BY r.created_at DESC
                                        LIMIT 6
                                    ");

                                    if (mysqli_num_rows($recent_query) > 0) {
                                        while ($row = mysqli_fetch_assoc($recent_query)) {
                                            // Pick badge color dynamically
                                            $status_class = match($row['status']) {
                                                'completed' => 'success',
                                                'active'    => 'warning',
                                                'pending'   => 'primary',
                                                'rejected'  => 'danger',
                                                default     => 'secondary'
                                            };

                                            echo "
                                            <tr>
                                                <td>" . htmlspecialchars($row['sender_name']) . " → " . htmlspecialchars($row['receiver_name']) . "</td>
                                                <td>" . htmlspecialchars($row['requested_skill'] ?? '-') . "</td>
                                                <td><span class='badge bg-{$status_class}'>" . ucfirst($row['status']) . "</span></td>
                                                <td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>
                                            </tr>
                                            ";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>No recent swap activities</td></tr>";
                                    }
                                    ?>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
               <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Quick Stats</h6>
                        </div>
                        <div class="card-body">
                            <?php
                            // ✅ New Users This Month
                            $new_users_query = mysqli_query($con, "
                                SELECT COUNT(*) as total 
                                FROM users 
                                WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
                                AND YEAR(created_at) = YEAR(CURRENT_DATE())
                            ");
                            $new_users = mysqli_fetch_assoc($new_users_query)['total'] ?? 0;

                            // ✅ Successful Swaps (completed requests vs total)
                            $total_requests_query = mysqli_query($con, "SELECT COUNT(*) as total FROM requests");
                            $completed_requests_query = mysqli_query($con, "SELECT COUNT(*) as completed FROM requests WHERE status='completed'");

                            $total_requests = mysqli_fetch_assoc($total_requests_query)['total'] ?? 1; // prevent divide by 0
                            $completed_requests = mysqli_fetch_assoc($completed_requests_query)['completed'] ?? 0;
                            $success_rate = round(($completed_requests / $total_requests) * 100);


                            // ✅ Fetch average rating from ratings table
                            $result = mysqli_query($con, "SELECT AVG(rating) as avg_rating FROM ratings");
                            $row = mysqli_fetch_assoc($result);

                            $user_satisfaction = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;

                            // Convert to percentage (e.g., 4.7/5 → 94%)
                            $satisfaction_percent = ($user_satisfaction / 5) * 100;


                            ?>

                            <div class="mb-3">
                                <div class="small text-muted">New Users This Month</div>
                                <div class="h5"><?php echo $new_users; ?></div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" style="width: <?php echo min($new_users,100); ?>%"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="small text-muted">Successful Swaps</div>
                                <div class="h5"><?php echo $success_rate; ?>%</div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-info" style="width: <?php echo $success_rate; ?>%"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="small text-muted">User Satisfaction</div>
                                <div class="h5"><?php echo $user_satisfaction; ?>/5</div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-warning" style="width: <?php echo $satisfaction_percent; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
</div>

</main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/assets/js/script.js">
        const totalUsers = <?= $total_users ?>;
</script>
</body> 
</html>
