<?php
include_once '../Database/db.php';
include 'token_functions.php'; 
session_start();

if (isset($_POST['complete']) && isset($_POST['request_id'])) {
    $request_id = intval($_POST['request_id']);
    $user_id = $_SESSION['user_id']; // logged-in user

    // 1. Get request details
    $req_query = mysqli_query($con, "
        SELECT * FROM requests WHERE id = $request_id AND status = 'active'
    ");

    if (mysqli_num_rows($req_query) > 0) {
        $request = mysqli_fetch_assoc($req_query);

        $sender_id = $request['sender_id'];
        $receiver_id = $request['receiver_id'];

        // 2. Update request status to completed
        mysqli_query($con, "UPDATE requests SET status = 'completed' WHERE id = $request_id");

        // 3. Define token transfer (example: 10 tokens per swap)
        $token_amount = 10;

        // Whoever is receiver gives tokens to sender (you can change logic)
        // Deduct tokens from sender
        updateTokens($sender_id, "Spent",-$token_amount,  "Swap completed successfully");

        // Add tokens to receiver
        updateTokens($receiver_id, "Earned",+$token_amount, "Swap completed successfully");


        $_SESSION['success'] = "Swap marked as completed & tokens transferred!";
    } else {
        $_SESSION['error'] = "Invalid request or already completed.";
    }

    header("Location: dashboard.php");
    exit();
}
?>
