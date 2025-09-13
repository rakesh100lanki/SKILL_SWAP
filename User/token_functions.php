<?php
include_once '../Database/db.php';

/**
 * Update user tokens (credit or debit)
 */
function updateTokens($user_id, $type, $amount, $description) {
    global $con;

    // Insert into transaction log
    $stmt = $con->prepare("INSERT INTO token_transactions (user_id, type, amount, description, transaction_date) 
                           VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isis", $user_id, $type, $amount, $description);
    $stmt->execute();

    // Update user balance
    if ($type == 'Earned') {
        $con->query("UPDATE tokens SET balance = balance + $amount WHERE user_id = $user_id");
    } else if ($type == 'Spent') {
        $con->query("UPDATE tokens SET balance = balance - $amount WHERE user_id = $user_id");
    }

    // If user doesn't exist in user_tokens yet, create it
    $check = $con->query("SELECT * FROM tokens WHERE user_id = $user_id");
    if ($check->num_rows == 0) {
        $con->query("INSERT INTO tokens (user_id, balance) VALUES ($user_id, $amount)");
    }

    return true;
}
?>
