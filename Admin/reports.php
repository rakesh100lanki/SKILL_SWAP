<?php
session_start();
include_once '../Database/db.php';

// Check if the user is logged in and is an admin.
// You'll need to implement your admin check logic here.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all reports with user names
$reports_query = "
    SELECT 
        r.id, 
        r.reason, 
        r.description, 
        r.status, 
        r.created_at,
        u1.name AS reporter_name,
        u2.name AS reported_user_name
    FROM 
        reports r
    JOIN 
        users u1 ON r.reported_by = u1.id
    JOIN 
        users u2 ON r.reported_user = u2.id
    ORDER BY 
        r.created_at DESC
";

$reports_result = mysqli_query($con, $reports_query);

// Function to get status badge class
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending':
            return 'bg-warning text-dark';
        case 'reviewed':
            return 'bg-info text-white';
        case 'resolved':
            return 'bg-success';
        case 'rejected':
            return 'bg-danger';
        default:
            return 'bg-secondary';
    }
}
?>

<?php include 'header.php'; ?>
<!-- This file contains the content for the Handle Reports section. -->
<div id="reports-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">User Reports Management</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Reports</option>
                        <option>Pending</option>
                        <option>In Review</option>
                        <option>Resolved</option>
                        <option>Dismissed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Priority</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search reports...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Reporter</th>
                            <th>Reported User</th>
                            <th>Reason</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($reports_result) > 0): ?>
                            <?php while ($report = mysqli_fetch_assoc($reports_result)): ?>
                                <tr>
                                    <td>#R<?php echo htmlspecialchars($report['id']); ?></td>
                                    <td><?php echo htmlspecialchars($report['reporter_name']); ?></td>
                                    <td><?php echo htmlspecialchars($report['reported_user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($report['reason']); ?></td>
                                    <td><?php echo htmlspecialchars($report['description']); ?></td>
                                    <td><span class="badge <?php echo getStatusBadgeClass($report['status']); ?>"><?php echo htmlspecialchars(ucfirst($report['status'])); ?></span></td>
                                    <td><?php echo date('Y-m-d', strtotime($report['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-info me-1" title="View Details" data-bs-toggle="modal" data-bs-target="#reportModal" data-report-id="<?php echo $report['id']; ?>"><i class="fas fa-eye"></i></button>
                                        <button class="btn btn-sm btn-outline-success me-1" title="Mark as Resolved"><i class="fas fa-check"></i></button>
                                        <button class="btn btn-sm btn-outline-danger" title="Reject Report"><i class="fas fa-times"></i></button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">No reports found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
