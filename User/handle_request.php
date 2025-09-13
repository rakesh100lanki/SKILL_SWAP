<?php
include_once '../Database/db.php';

if (isset($_POST['request_id'], $_POST['action'])) {
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'];

    if ($action === 'accept') {
        mysqli_query($con, "UPDATE requests SET status='active' WHERE id=$request_id");
    } elseif ($action === 'reject') {
        mysqli_query($con, "UPDATE requests SET status='rejected' WHERE id=$request_id");
    } elseif ($action === 'complete') {
        mysqli_query($con, "UPDATE requests SET status='completed' WHERE id=$request_id");
    }
}

header("Location: dashboard.php"); 
exit();
?>
