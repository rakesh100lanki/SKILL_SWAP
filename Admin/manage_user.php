<?php
    session_start();

    include_once '../Database/db.php';
    include_once 'header.php';

    $result = mysqli_query($con, "SELECT * FROM users");
?>

<div id="users-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">User Management</h6>
            <!-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus me-1"></i>Add New User
            </button> -->
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Search users..." id="userSearch">
                </div>
                <!-- <div class="col-md-6">
                    <select class="form-select">
                        <option>All Roles</option>
                        <option>Admin</option>
                        <option>Moderator</option>
                        <option>User</option>
                    </select>
                </div> -->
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
                                if ($row['status'] == 'Active') {
                                    $status_badge_class = 'bg-success';
                                } elseif ($row['status'] == 'Suspended') {
                                    $status_badge_class = 'bg-warning';
                                } elseif ($row['status'] == 'Inactive') {
                                    $status_badge_class = 'bg-danger';
                                } else {
                                    $status_badge_class = 'bg-secondary'; 
                                }
                        ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><span class="badge <?= $status_badge_class ?>"><?= $row['status'] ?></span></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td>
                                        <!-- <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit User"><i class="fas fa-edit"></i></a> -->
                                        <!-- Delete button: Links to a delete script with the user ID -->
                                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete User" onclick="return confirm('Are you sure you want to delete this user?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                        <?php
                        }
                        } else {
                            // Display a message if no users are found
                            echo '<tr><td colspan="7" class="text-center">No users found.</td></tr>';
                        }
                        ?>
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add User Modal (new modal for this page) -->
    <!-- <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select" required>
                                <option>User</option>
                                <option>Moderator</option>
                                <option>Admin</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">Add User</button>
                </div>
            </div>
        </div>
    </div> -->
</div>

<script src="assets/assets/js/script.js"></script>
