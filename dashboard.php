<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/session.php';
require_customer_login();

$customerId = (int) $_SESSION['customer_id'];

$customerQuery = $pdo->prepare(
    'SELECT full_name, email, points_balance FROM customers
     WHERE customer_id = :customer_id AND account_status = "active" LIMIT 1'
);
$customerQuery->execute(['customer_id' => $customerId]);
$customer = $customerQuery->fetch();

if (!$customer) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

// Active reward choices are stored in the rewards table added by the migration.
$rewards = [];
$purchaseHistory = [];
$pointsHistory = [];
$redemptionHistory = [];
$dashboardNotice = '';

try {
    $rewardQuery = $pdo->query(
        'SELECT reward_id, reward_name, description, points_required
         FROM rewards WHERE is_active = 1 ORDER BY points_required ASC'
    );
    $rewards = $rewardQuery->fetchAll();
} catch (PDOException $exception) {
    error_log('Dashboard rewards query failed: ' . $exception->getMessage());
    $dashboardNotice = 'Some dashboard information is unavailable. Please check the database migration.';
}

// The current schema does not record invoices/orders. Claimed box codes are shown
// as product activity until a full sales/order module is added.
$purchaseQuery = $pdo->prepare(
    "SELECT p.product_name, rc.points_value, rc.redeemed_at
     FROM reward_codes rc
     INNER JOIN products p ON p.product_id = rc.product_id
     WHERE rc.redeemed_by_customer_id = :customer_id
     ORDER BY rc.redeemed_at DESC
     LIMIT 10"
);
$purchaseQuery->execute(['customer_id' => $customerId]);
$purchaseHistory = $purchaseQuery->fetchAll();

$pointsQuery = $pdo->prepare(
    'SELECT transaction_type, points_change, description, created_at
     FROM points_transactions
     WHERE customer_id = :customer_id
     ORDER BY created_at DESC, transaction_id DESC
     LIMIT 10'
);
$pointsQuery->execute(['customer_id' => $customerId]);
$pointsHistory = $pointsQuery->fetchAll();

$redemptionQuery = $pdo->prepare(
    'SELECT reward_description, points_spent, redemption_status, requested_at
     FROM reward_redemptions
     WHERE customer_id = :customer_id
     ORDER BY requested_at DESC
     LIMIT 10'
);
$redemptionQuery->execute(['customer_id' => $customerId]);
$redemptionHistory = $redemptionQuery->fetchAll();

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Dashboard | Customer Loyalty Rewards System</title>
    <link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand brand-light" href="../index.php">Customer Loyalty Rewards System</a>
        <nav>
            <span><?= h($customer['full_name']) ?></span>
            <a href="claim_code.php">Claim Box Points</a>
            <a href="redeem_reward.php">Redeem Rewards</a>
            <a class="logout" href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="dashboard">
    <section class="welcome">
        <div>
            <p class="eyebrow">CUSTOMER DASHBOARD</p>
            <h1>Welcome, <?= h($customer['full_name']) ?>!</h1>
            <p class="muted"><?= h($customer['email']) ?></p>
        </div>
        <div class="points-card">
            <span>Total reward points</span>
            <strong><?= number_format((int) $customer['points_balance']) ?></strong>
        </div>
    </section>

    <?php if ($dashboardNotice): ?>
        <div class="alert error"><?= h($dashboardNotice) ?></div>
    <?php endif; ?>

    <section class="section">
        <div class="section-heading">
            <h2>Available Rewards</h2>
            <p>Rewards you may be able to claim with your points.</p>
        </div>
        <?php if (!$rewards): ?>
            <div class="empty">No rewards have been added by the factory yet.</div>
        <?php else: ?>
            <div class="reward-grid">
                <?php foreach ($rewards as $reward): ?>
                    <article class="reward-card">
                        <h3><?= h($reward['reward_name']) ?></h3>
                        <p><?= h($reward['description']) ?></p>
                        <strong><?= number_format((int) $reward['points_required']) ?> points</strong>
                        <?php if ((int) $customer['points_balance'] >= (int) $reward['points_required']): ?>
                            <span class="badge available">Points available</span>
                        <?php else: ?>
                            <span class="badge locked">Need more points</span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p class="small-note"><a class="button" href="redeem_reward.php">Open Rewards Store &amp; Redemption History</a></p>
    </section>

    <section class="section">
        <div class="section-heading"><h2>Purchase / Box Code History</h2>
            <p>Products for which you have successfully claimed a box reward code.</p></div>
        <?php if (!$purchaseHistory): ?>
            <div class="empty">No claimed product box codes found yet.</div>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Product</th><th>Points earned</th><th>Code claimed on</th></tr></thead>
                <tbody>
                <?php foreach ($purchaseHistory as $item): ?>
                    <tr><td><?= h($item['product_name']) ?></td>
                        <td>+<?= number_format((int) $item['points_value']) ?></td>
                        <td><?= h($item['redeemed_at']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>

    <section class="section">
        <div class="section-heading"><h2>Points History</h2><p>Your latest points activity.</p></div>
        <?php if (!$pointsHistory): ?>
            <div class="empty">No points transactions found yet.</div>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Activity</th><th>Details</th><th>Points</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($pointsHistory as $item): ?>
                    <tr><td><?= h(ucfirst($item['transaction_type'])) ?></td>
                        <td><?= h($item['description']) ?></td>
                        <td class="<?= (int) $item['points_change'] >= 0 ? 'positive' : 'negative' ?>">
                            <?= (int) $item['points_change'] > 0 ? '+' : '' ?><?= number_format((int) $item['points_change']) ?>
                        </td><td><?= h($item['created_at']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>

    <section class="section">
        <div class="section-heading"><h2>Reward Request History</h2><p>Status of your reward requests.</p></div>
        <?php if (!$redemptionHistory): ?>
            <div class="empty">You have not requested any rewards yet.</div>
        <?php else: ?>
            <div class="table-wrap"><table>
                <thead><tr><th>Reward</th><th>Points spent</th><th>Status</th><th>Requested</th></tr></thead>
                <tbody>
                <?php foreach ($redemptionHistory as $item): ?>
                    <tr><td><?= h($item['reward_description']) ?></td>
                        <td><?= number_format((int) $item['points_spent']) ?></td>
                        <td><?= h(ucfirst($item['redemption_status'])) ?></td>
                        <td><?= h($item['requested_at']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
