<?php
session_start();
include_once '../Database/db.php';
include_once 'header.php';

// ✅ Handle status update
if (isset($_POST['update_status'])) {
    $user_id = intval($_POST['user_id']);
    $new_status = mysqli_real_escape_string($con, $_POST['status']);
    mysqli_query($con, "UPDATE users SET status='$new_status' WHERE id='$user_id'");
}

// ✅ Handle delete user
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM users WHERE id='$delete_id'");
    header("Location: delete_user.php?msg=User+deleted+successfully");
    exit();
}
$where = "";
if (isset($_GET['filter_status']) && $_GET['filter_status'] != "") {
    $filter_status = mysqli_real_escape_string($con, $_GET['filter_status']);
    $where = "WHERE status = '$filter_status'";
}
$result = mysqli_query($con, "SELECT * FROM users $where ORDER BY id DESC");

?>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<div id="users-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">User Management</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Search users..." id="userSearch">
                </div>
                <div class="col-md-4">
                    <form method="GET" class="d-flex">
                        <select name="filter_status" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">-- All Users --</option>
                            <option value="active" <?= (isset($_GET['filter_status']) && $_GET['filter_status']=='active') ? 'selected' : '' ?>>Active</option>
                            <option value="blocked" <?= (isset($_GET['filter_status']) && $_GET['filter_status']=='blocked') ? 'selected' : '' ?>>Blocked</option>
                            <option value="deleted" <?= (isset($_GET['filter_status']) && $_GET['filter_status']=='deleted') ? 'selected' : '' ?>>Deleted</option>
                        </select>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_badge_class = '';
                            if ($row['status'] == 'active') {
                                $status_badge_class = 'bg-success';
                            } elseif ($row['status'] == 'blocked') {
                                $status_badge_class = 'bg-warning';
                            } elseif ($row['status'] == 'deleted') {
                                $status_badge_class = 'bg-danger';
                            } else {
                                $status_badge_class = 'bg-secondary';
                            }
                            ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><span class="badge <?= $status_badge_class ?>"><?= $row['status'] ?></span></td>
                                <td><?= $row['last_login'] ?? 'N/A' ?></td>
                                <td class="text-right">
                                    <!-- View -->
                                    <a href="javascript:void(0);" class="text-primary me-3 view-user" 
                                    data-id="<?= $row['id'] ?>" title="View User">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Block / Unblock -->
                                    <?php if ($row['status'] == 'active') { ?>
                                        <a href="update_user_status.php?id=<?= $row['id'] ?>&status=blocked" 
                                        class="text-warning me-3" 
                                        onclick="return confirm('Are you sure you want to block this user?');" 
                                        title="Block User">
                                            <i class="bi bi-person-x"></i>
                                        </a>
                                    <?php } elseif ($row['status'] == 'blocked') { ?>
                                        <a href="update_user_status.php?id=<?= $row['id'] ?>&status=active" 
                                        class="text-success me-3" 
                                        onclick="return confirm('Are you sure you want to unblock this user?');" 
                                        title="Unblock User">
                                            <i class="bi bi-person-check"></i>
                                        </a>
                                    <?php } ?>

                                    <!-- Delete -->
                                    <?php if ($row['status'] != 'deleted') { ?>
                                        <a href="update_user_status.php?id=<?= $row['id'] ?>&status=deleted" 
                                        class="text-danger" 
                                        onclick="return confirm('Are you sure you want to delete this user?');" 
                                        title="Delete User">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php } ?>
                                </td>

                            

                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">No users found.</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- User Profile Modal -->
<div class="modal fade" id="userProfileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">User Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="userProfileContent">
        <!-- User details will load here -->
        <p class="text-muted">Loading...</p>
      </div>
    </div>
  </div>
</div>


<script src="assets/assets/js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ✅ Search functionality
    document.getElementById('userSearch').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('table tbody tr');
        rows.forEach(row => {
            const name = row.cells[1].textContent.toLowerCase();
            const email = row.cells[2].textContent.toLowerCase();
            if (name.includes(query) || email.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
<script>
document.querySelectorAll('.view-user').forEach(button => {
    button.addEventListener('click', function() {
        let userId = this.getAttribute('data-id');
        fetch('get_user_profile.php?id=' + userId)
            .then(response => response.text())
            .then(data => {
                document.getElementById('userProfileContent').innerHTML = data;
                new bootstrap.Modal(document.getElementById('userProfileModal')).show();
            });
    });
});
</script>
