<?php
include_once '../Database/db.php';
include_once 'header.php';

// Filters
$where = "1=1";
if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($con, $_GET['status']);
    $where .= " AND r.status = '$status'";
}
if (!empty($_GET['date'])) {
    $date = mysqli_real_escape_string($con, $_GET['date']);
    $where .= " AND DATE(r.created_at) = '$date'";
}
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $where .= " AND (u1.name LIKE '%$search%' OR u2.name LIKE '%$search%')";
}

// Fetch swap data
$query = mysqli_query($con, "
    SELECT r.id, r.status, r.created_at, r.requested_skill,
           u1.name AS sender_name, u2.name AS receiver_name
    FROM requests r
    JOIN users u1 ON r.sender_id = u1.id
    JOIN users u2 ON r.receiver_id = u2.id
    WHERE $where
    ORDER BY r.created_at DESC
");
?>

<div id="swaps-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Monitor Swap Activities</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row mb-3">
                <div class="col-md-4">
                    <select class="form-select" name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" <?= (isset($_GET['status']) && $_GET['status']=='pending')?'selected':'' ?>>Pending</option>
                        <option value="active" <?= (isset($_GET['status']) && $_GET['status']=='active')?'selected':'' ?>>In Progress</option>
                        <option value="completed" <?= (isset($_GET['status']) && $_GET['status']=='completed')?'selected':'' ?>>Completed</option>
                        <option value="rejected" <?= (isset($_GET['status']) && $_GET['status']=='rejected')?'selected':'' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="date" class="form-control" name="date" value="<?= $_GET['date'] ?? '' ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Search by user..." value="<?= $_GET['search'] ?? '' ?>">
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Swap ID</th>
                            <th>Participants</th>
                            <th>Skills Exchanged</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0) { ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                                <tr>
                                    <td>#SW<?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['sender_name']) ?> ↔ <?= htmlspecialchars($row['receiver_name']) ?></td>
                                    <td><?= htmlspecialchars($row['requested_skill']) ?> ↔ (Other’s skill)</td>
                                    <td><?= date("Y-m-d", strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <?php 
                                            $status_class = "bg-secondary";
                                            if ($row['status'] == "completed") $status_class = "bg-success";
                                            elseif ($row['status'] == "active") $status_class = "bg-warning";
                                            elseif ($row['status'] == "pending") $status_class = "bg-primary";
                                            elseif ($row['status'] == "rejected") $status_class = "bg-danger";
                                        ?>
                                        <span class="badge <?= $status_class ?>"><?= ucfirst($row['status']) ?></span>
                                    </td>
                                    <td>
                                        <div class="progress">
                                            <?php 
                                                $progress = 0;
                                                if ($row['status'] == "pending") $progress = 10;
                                                elseif ($row['status'] == "active") $progress = 65;
                                                elseif ($row['status'] == "completed") $progress = 100;
                                                elseif ($row['status'] == "rejected") $progress = 0;
                                            ?>
                                            <div class="progress-bar <?= $status_class ?>" style="width: <?= $progress ?>%"><?= $progress ?>%</div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="view_swap.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></a>
                                        
                            <?php } ?>
                        <?php } else { ?>
                            <tr><td colspan="7" class="text-center">No swaps found.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
