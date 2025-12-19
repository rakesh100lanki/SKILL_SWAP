<?php
include_once '../Database/db.php';

if (isset($_POST['request_id'], $_POST['action'])) {
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'];

    if ($action === 'accept') {
        // Accept → Active
        mysqli_query($con, "UPDATE requests SET status='active', accepted_at=NOW() WHERE id=$request_id");
    } elseif ($action === 'reject') {
        // Reject
        mysqli_query($con, "UPDATE requests SET status='rejected' WHERE id=$request_id");
    }
    // ❌ remove the "complete" here
}

header("Location: dashboard.php"); 
exit();
?>
