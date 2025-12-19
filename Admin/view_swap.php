<?php
include_once '../Database/db.php';
include_once 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>No swap ID provided.</div>";
    exit;
}

$request_id = intval($_GET['id']);

// Fetch swap details
$query = mysqli_query($con, "
    SELECT r.*, 
           u1.name AS sender_name, u1.email AS sender_email, u1.skills AS sender_skills,
           u2.name AS receiver_name, u2.email AS receiver_email, u2.skills AS receiver_skills
    FROM requests r
    JOIN users u1 ON r.sender_id = u1.id
    JOIN users u2 ON r.receiver_id = u2.id
    WHERE r.id = $request_id
");

if (mysqli_num_rows($query) == 0) {
    echo "<div class='alert alert-danger'>Swap not found.</div>";
    exit;
}

$swap = mysqli_fetch_assoc($query);
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0">Swap Details - #SW<?= $swap['id'] ?></h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary">Sender</h6>
                    <p><strong>Name:</strong> <?= htmlspecialchars($swap['sender_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($swap['sender_email']) ?></p>
                    <p><strong>Skills:</strong> <?= htmlspecialchars($swap['sender_skills']) ?></p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-success">Receiver</h6>
                    <p><strong>Name:</strong> <?= htmlspecialchars($swap['receiver_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($swap['receiver_email']) ?></p>
                    <p><strong>Skills:</strong> <?= htmlspecialchars($swap['receiver_skills']) ?></p>
                </div>
            </div>

            <hr>

            <h6 class="fw-bold">Swap Info</h6>
            <p><strong>Status:</strong> 
                <span class="badge 
                    <?php 
                        if ($swap['status'] == 'completed') echo 'bg-success';
                        elseif ($swap['status'] == 'active') echo 'bg-warning';
                        elseif ($swap['status'] == 'pending') echo 'bg-primary';
                        else echo 'bg-danger';
                    ?>">
                    <?= ucfirst($swap['status']) ?>
                </span>
            </p>
            <p><strong>Requested Skill:</strong> <?= htmlspecialchars($swap['requested_skill']) ?></p>
            <p><strong>Created At:</strong> <?= date("Y-m-d H:i", strtotime($swap['created_at'])) ?></p>
            
            <hr>

            <h6 class="fw-bold">Actions</h6>
            <a href="edit_swap.php?id=<?= $swap['id'] ?>" class="btn btn-sm btn-warning">
                <i class="fas fa-edit"></i> Edit Swap
            </a>
            <a href="manage_swap.php" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Swaps
            </a>
        </div>
    </div>
</div>
