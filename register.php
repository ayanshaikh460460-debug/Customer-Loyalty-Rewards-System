<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/session.php';

if (customer_is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$fullName = '';
$email = '';
$mobile = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mobile = trim($_POST['mobile_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your form session expired. Please try again.';
    }
    if ($fullName === '' || mb_strlen($fullName) > 120) {
        $errors[] = 'Enter your full name (maximum 120 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile)) {
        $errors[] = 'Enter a valid mobile number (7 to 20 characters).';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Password and confirm password do not match.';
    }

    if (!$errors) {
        try {
            $check = $pdo->prepare('SELECT customer_id FROM customers WHERE email = :email LIMIT 1');
            $check->execute(['email' => $email]);

            if ($check->fetch()) {
                $errors[] = 'This email is already registered. Please log in.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare(
                    'INSERT INTO customers (full_name, email, phone, password_hash)
                     VALUES (:full_name, :email, :phone, :password_hash)'
                );
                $insert->execute([
                    'full_name' => $fullName,
                    'email' => $email,
                    'phone' => $mobile,
                    'password_hash' => $passwordHash,
                ]);

                session_regenerate_id(true);
                $_SESSION['customer_id'] = (int) $pdo->lastInsertId();
                $_SESSION['customer_name'] = $fullName;
                $_SESSION['user_type'] = 'customer';
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $exception) {
            // Unique constraints also protect against two registrations arriving simultaneously.
            if ($exception->getCode() === '23000') {
                $errors[] = 'This email or mobile number is already registered.';
            } else {
                error_log('Customer registration failed: ' . $exception->getMessage());
                $errors[] = 'Registration could not be completed. Please try again.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Registration | Customer Loyalty Rewards System</title>
    <link rel="stylesheet" href="../assets/css/customer.css">
</head>
<body>
<main class="auth-wrap">
    <section class="panel">
        <a class="brand" href="../index.php">Customer Loyalty Rewards System</a>
        <h1>Create your account</h1>
        <p class="muted">Register to collect points from eligible product boxes.</p>

        <?php if ($errors): ?>
            <div class="alert error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <label for="full_name">Full Name</label>
            <input id="full_name" name="full_name" type="text" maxlength="120" required
                   autocomplete="name" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>">

            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="190" required
                   autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

            <label for="mobile_number">Mobile Number</label>
            <input id="mobile_number" name="mobile_number" type="tel" maxlength="20" required
                   autocomplete="tel" value="<?= htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8') ?>">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password">

            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" required autocomplete="new-password">

            <button class="button" type="submit">Create Account</button>
        </form>
        <p class="below">Already registered? <a href="login.php">Login here</a>.</p>
        <p class="below"><a href="../index.php">Back to home</a></p>
    </section>
</main>
</body>
</html>
