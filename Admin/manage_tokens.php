<?php
session_start();
include_once '../Database/db.php';
include_once 'header.php'; 

if (!isset($con) || !$con) {
    echo "<div class='alert alert-danger' role='alert'>Database connection not established. Please configure your database connection.</div>";
    $total_tokens = 0;
    $tokens_in_circulation = 0;
    $tokens_earned_today = 0;
    $tokens_spent_today = 0;
    $result_transactions = []; 
} else {

    $total_tokens_query = "SELECT SUM(token_balance) AS total_sum FROM users";
    $total_tokens_result = mysqli_query($con, $total_tokens_query);
    $total_tokens = $total_tokens_result ? (int)mysqli_fetch_assoc($total_tokens_result)['total_sum'] : 0;
    $tokens_in_circulation = $total_tokens; 

    $today = date('Y-m-d');
    $tokens_earned_today_query = "SELECT SUM(amount) AS earned_sum FROM token_transactions WHERE type IN ('Earned', 'Adjusted_Add') AND DATE(transaction_date) = '$today'";
    $tokens_earned_today_result = mysqli_query($con, $tokens_earned_today_query);
    $tokens_earned_today = $tokens_earned_today_result ? (int)mysqli_fetch_assoc($tokens_earned_today_result)['earned_sum'] : 0;

    $tokens_spent_today_query = "SELECT SUM(amount) AS spent_sum FROM token_transactions WHERE type IN ('Spent', 'Adjusted_Remove') AND DATE(transaction_date) = '$today'";
    $tokens_spent_today_result = mysqli_query($con, $tokens_spent_today_query);
    $tokens_spent_today = $tokens_spent_today_result ? (int)mysqli_fetch_assoc($tokens_spent_today_result)['spent_sum'] : 0;

    $sql_transactions = "SELECT tt.id, u.name AS user_name, u.email AS user_email, tt.type, tt.amount, tt.description, tt.transaction_date
                         FROM token_transactions tt
                         JOIN users u ON tt.user_id = u.id
                         ORDER BY tt.transaction_date DESC
                         LIMIT 50"; 

    $result_transactions = mysqli_query($con, $sql_transactions);

    if (!$result_transactions) {
        echo "<p class='text-danger'>Error fetching token transactions: " . mysqli_error($con) . "</p>";
        $result_transactions = []; 
    }
}
?>

<div id="tokens-section" class="content-section">
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Tokens</h5>
                    <h2 class="text-primary"><?= number_format($total_tokens) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Tokens in Circulation</h5>
                    <h2 class="text-success"><?= number_format($tokens_in_circulation) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Tokens Earned Today</h5>
                    <h2 class="text-info"><?= number_format($tokens_earned_today) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Tokens Spent Today</h5>
                    <h2 class="text-warning"><?= number_format($tokens_spent_today) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Token Transactions</h6>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#adjustTokensModal">
                <i class="fas fa-coins me-1"></i>Adjust Tokens
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>User</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Status</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (is_object($result_transactions) && mysqli_num_rows($result_transactions) > 0) {
                            while ($row = mysqli_fetch_assoc($result_transactions)) {
                                $badge_class = '';
                                if ($row['type'] == 'Earned' || $row['type'] == 'Adjusted_Add') {
                                    $badge_class = 'bg-success';
                                } elseif ($row['type'] == 'Spent' || $row['type'] == 'Adjusted_Remove') {
                                    $badge_class = 'bg-danger';
                                } else {
                                    $badge_class = 'bg-primary'; 
                                }

                                // Display amount with sign
                                $display_amount = ($row['type'] == 'Earned' || $row['type'] == 'Adjusted_Add') ? '+' . $row['amount'] : '-' . $row['amount'];
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['user_name']) ?> (<?= htmlspecialchars($row['user_email']) ?>)</td>
                                    <td><span class="badge <?= $badge_class ?>"><?= htmlspecialchars(str_replace('_', ' ', $row['type'])) ?></span></td>
                                    <td><?= htmlspecialchars($display_amount) ?></td>
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                    <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($row['transaction_date']))) ?></td>
                                    <td><span class="badge bg-secondary">Logged</span></td> <!-- 'Status' can simply indicate it's logged -->
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="7" class="text-center">No token transactions found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
