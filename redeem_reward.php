<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/session.php';
require_customer_login();

$customerId = (int) $_SESSION['customer_id'];
$message = '';
$messageType = 'error';
if (!empty($_SESSION['redemption_flash'])) {
    $message = (string) $_SESSION['redemption_flash']['message'];
    $messageType = (string) $_SESSION['redemption_flash']['type'];
    unset($_SESSION['redemption_flash']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $submissionKey = $_POST['submission_key'] ?? '';
    $rewardId = filter_var($_POST['reward_id'] ?? null, FILTER_VALIDATE_INT);
    if (!verify_csrf_token(is_string($token) ? $token : null)) {
        $message = 'Your session token is invalid. Refresh the page and try again.';
    } elseif (!is_string($submissionKey) || !preg_match('/^[a-f0-9]{64}$/', $submissionKey) || !$rewardId || $rewardId < 1) {
        $message = 'Please select a valid reward and submit again.';
    } else {
        try {
            $pdo->beginTransaction();
            // Lock reward and customer rows so concurrent redemptions cannot overspend.
            $rewardStmt = $pdo->prepare('SELECT reward_id, reward_name, points_required FROM rewards WHERE reward_id = :id AND is_active = 1 FOR UPDATE');
            $rewardStmt->execute(['id' => $rewardId]);
            $reward = $rewardStmt->fetch();
            if (!$reward) {
                throw new DomainException('This reward is not currently available.');
            }
            $customerStmt = $pdo->prepare("SELECT customer_id, points_balance FROM customers WHERE customer_id = :id AND account_status = 'active' FOR UPDATE");
            $customerStmt->execute(['id' => $customerId]);
            $customer = $customerStmt->fetch();
            if (!$customer) {
                throw new DomainException('Your account is not active. Please contact support.');
            }
            $cost = (int) $reward['points_required'];
            $balance = (int) $customer['points_balance'];
            if ($cost < 1) {
                throw new DomainException('This reward has an invalid points cost. Please contact support.');
            }
            if ($balance < $cost) {
                throw new DomainException('You do not have enough points for this reward.');
            }
            $reference = 'RDM-' . strtoupper(bin2hex(random_bytes(8)));
            $insert = $pdo->prepare("INSERT INTO reward_redemptions (customer_id, reward_id, redemption_reference, submission_key, reward_description, points_spent, redemption_status) VALUES (:customer, :reward, :reference, :submission, :description, :points, 'requested')");
            $insert->execute([
                'customer' => $customerId,
                'reward' => (int) $reward['reward_id'],
                'reference' => $reference,
                'submission' => $submissionKey,
                'description' => (string) $reward['reward_name'],
                'points' => $cost,
            ]);
            $redemptionId = (int) $pdo->lastInsertId();
            $deduct = $pdo->prepare('UPDATE customers SET points_balance = points_balance - :points WHERE customer_id = :customer AND points_balance >= :minimum');
            $deduct->execute(['points' => $cost, 'customer' => $customerId, 'minimum' => $cost]);
            if ($deduct->rowCount() !== 1) {
                throw new DomainException('Your points balance changed. Refresh and try again.');
            }
            $ledger = $pdo->prepare("INSERT INTO points_transactions (customer_id, redemption_id, transaction_type, points_change, description) VALUES (:customer, :redemption, 'redeem', :change, :description)");
            $ledger->execute([
                'customer' => $customerId,
                'redemption' => $redemptionId,
                'change' => -$cost,
                'description' => 'Redeemed reward: ' . (string) $reward['reward_name'] . ' (' . $reference . ')',
            ]);
            $pdo->commit();
            $_SESSION['redemption_flash'] = ['type' => 'success', 'message' => 'Reward requested successfully. Your reference is ' . $reference . '.'];
        } catch (DomainException $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $_SESSION['redemption_flash'] = ['type' => 'error', 'message' => $exception->getMessage()];
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('Reward redemption database error: ' . $exception->getMessage());
            $_SESSION['redemption_flash'] = ['type' => 'error', 'message' => 'This request may already have been submitted, or it could not be processed. Refresh your dashboard and check redemption history.'];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('Reward redemption error: ' . $exception->getMessage());
            $_SESSION['redemption_flash'] = ['type' => 'error', 'message' => 'We could not process your request right now. Please try again.'];
        }
    }
    header('Location: redeem_reward.php');
    exit;
}

$balanceStmt = $pdo->prepare('SELECT points_balance FROM customers WHERE customer_id = :id');
$balanceStmt->execute(['id' => $customerId]);
$balance = (int) ($balanceStmt->fetchColumn() ?: 0);
$rewards = $pdo->query('SELECT reward_id, reward_name, description, points_required FROM rewards WHERE is_active = 1 ORDER BY points_required ASC, reward_name ASC')->fetchAll();
$historyStmt = $pdo->prepare('SELECT redemption_reference, reward_description, points_spent, redemption_status, requested_at FROM reward_redemptions WHERE customer_id = :id ORDER BY requested_at DESC, redemption_id DESC LIMIT 30');
$historyStmt->execute(['id' => $customerId]);
$history = $historyStmt->fetchAll();
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Redeem Rewards | Factory Rewards</title><link rel="stylesheet" href="../assets/css/rewards.css"></head>
<body><header class="bar"><a href="dashboard.php">Factory Rewards</a><nav><a href="dashboard.php">Dashboard</a><a href="claim_code.php">Claim Box Points</a><a href="logout.php">Logout</a></nav></header>
<main class="wrap"><section class="loyalty-hero"><div><p class="eyebrow">REWARDS STORE</p><h1>Redeem your points</h1><p>Choose a reward and confirm your redemption. Points are deducted securely after the request is accepted.</p></div><div class="balance-tile"><span>Available points</span><strong><?= number_format($balance) ?></strong></div></section>
<?php if ($message !== ''): ?><div class="<?= $messageType === 'success' ? 'success' : 'error' ?>" role="status"><?= e($message) ?></div><?php endif; ?>
<section class="section-title"><h2>Rewards catalogue</h2><p>Each reward shows its points cost and availability based on your balance.</p></section>
<?php if (!$rewards): ?><div class="panel">No rewards are available at the moment. Please check again later.</div><?php else: ?><div class="reward-grid"><?php foreach ($rewards as $reward): $cost=(int)$reward['points_required']; $canRedeem=$balance >= $cost; ?><article class="reward-card"><div class="reward-icon">★</div><h3><?= e((string)$reward['reward_name']) ?></h3><p><?= e((string)($reward['description'] ?? '')) ?></p><div class="reward-cost"><?= number_format($cost) ?> <span>points</span></div><?php if ($canRedeem): ?><form method="post" action="redeem_reward.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="submission_key" value="<?= e(bin2hex(random_bytes(32))) ?>"><input type="hidden" name="reward_id" value="<?= (int)$reward['reward_id'] ?>"><button type="submit">Redeem reward</button></form><?php else: ?><button type="button" class="disabled-button" disabled>Need <?= number_format($cost-$balance) ?> more points</button><?php endif; ?></article><?php endforeach; ?></div><?php endif; ?>
<section class="panel history-panel"><div class="section-title"><h2>Redemption history</h2><p>Keep your reference number for future communication with the factory.</p></div><?php if (!$history): ?><p class="empty-state">You have not redeemed any rewards yet.</p><?php else: ?><div class="table-scroll"><table><thead><tr><th>Reference</th><th>Reward</th><th>Points spent</th><th>Status</th><th>Date</th></tr></thead><tbody><?php foreach ($history as $item): ?><tr><td class="reference"><?= e((string)($item['redemption_reference'] ?? 'Pending migration')) ?></td><td><?= e((string)$item['reward_description']) ?></td><td><?= number_format((int)$item['points_spent']) ?></td><td><span class="status-pill"><?= e(ucfirst((string)$item['redemption_status'])) ?></span></td><td><?= e((string)$item['requested_at']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
</main></body></html>
