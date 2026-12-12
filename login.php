<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/session.php';

if (customer_is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Your form session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email and password.';
    } else {
        try {
            $statement = $pdo->prepare(
                "SELECT customer_id, full_name, email, password_hash, account_status
                 FROM customers WHERE email = :email LIMIT 1"
            );
            $statement->execute(['email' => $email]);
            $customer = $statement->fetch();

            if ($customer && $customer['account_status'] === 'active'
                && password_verify($password, $customer['password_hash'])) {

                session_regenerate_id(true);
                $_SESSION['customer_id'] = (int) $customer['customer_id'];
                $_SESSION['customer_name'] = $customer['full_name'];
                $_SESSION['user_type'] = 'customer';
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: dashboard.php');
                exit;
            }
            $error = 'Invalid email or password, or the account is not active.';
        } catch (PDOException $exception) {
            error_log('Customer login failed: ' . $exception->getMessage());
            $error = 'Login is temporarily unavailable. Please try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Login | Customer Loyalty Rewards System</title>
    <link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<main class="auth-wrap">
    <section class="panel">
        <a class="brand" href="../index.php">Customer Loyalty Rewards System</a>
        <h1>Customer Login</h1>
        <p class="muted">Sign in to view your reward points and activity.</p>

        <?php if ($error !== ''): ?>
            <div class="alert error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="190" required
                   autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">

            <button class="button" type="submit">Login</button>
        </form>
        <p class="below">New customer? <a href="register.php">Create an account</a>.</p>
    </section>
</main>
</body>
</html>
