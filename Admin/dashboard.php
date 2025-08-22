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
                                            <th>Skill Offered</th>
                                            <th>Skill Requested</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>John Doe</td>
                                            <td>Web Development</td>
                                            <td>Graphic Design</td>
                                            <td><span class="badge bg-success">Completed</span></td>
                                            <td>2025-01-08</td>
                                        </tr>
                                        <tr>
                                            <td>Jane Smith</td>
                                            <td>Digital Marketing</td>
                                            <td>Photography</td>
                                            <td><span class="badge bg-warning">In Progress</span></td>
                                            <td>2025-01-07</td>
                                        </tr>
                                        <tr>
                                            <td>Mike Johnson</td>
                                            <td>Content Writing</td>
                                            <td>Video Editing</td>
                                            <td><span class="badge bg-primary">Pending</span></td>
                                            <td>2025-01-06</td>
                                        </tr>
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
                            <div class="mb-3">
                                <div class="small text-muted">New Users This Month</div>
                                <div class="h5">247</div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" style="width: 78%"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="small text-muted">Successful Swaps</div>
                                <div class="h5">89%</div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-info" style="width: 89%"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="small text-muted">User Satisfaction</div>
                                <div class="h5">4.7/5</div>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-warning" style="width: 94%"></div>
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
