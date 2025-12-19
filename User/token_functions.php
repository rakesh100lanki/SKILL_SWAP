<?php
include_once '../Database/db.php';

/**
 * Update user tokens (credit or debit)
 * @param int $user_id
 * @param string $type ('Earned' or 'Spent')
 * @param int $amount
 * @param string $description
 * @return bool|string  true on success, error message on failure
 */
function updateTokens($user_id, $type, $amount, $description) {
    global $con;

    // Ensure amount is positive
    $amount = abs((int)$amount);

    // Get current balance
    $result = $con->query("SELECT balance FROM tokens WHERE user_id = $user_id");
    $current_balance = 0;

    if ($result && $row = $result->fetch_assoc()) {
        $current_balance = $row['balance'];
    } else {
        // Create a new record if not exists
        $con->query("INSERT INTO tokens (user_id, balance) VALUES ($user_id, 0)");
    }

    // If spending, check balance first
    if ($type === 'Spent') {
        if ($current_balance < $amount) {
            return "❌ Not enough tokens to complete this action.";
        }
        $new_balance = $current_balance - $amount;
    } else {
        $new_balance = $current_balance + $amount;
    }

    // Insert into transaction log (amount stored as positive, type determines direction)
    $stmt = $con->prepare("INSERT INTO token_transactions (user_id, type, amount, description, transaction_date) 
                           VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isis", $user_id, $type, $amount, $description);
    $stmt->execute();

    // Update user balance
    $con->query("UPDATE tokens SET balance = $new_balance WHERE user_id = $user_id");

    return true;
}
?>
