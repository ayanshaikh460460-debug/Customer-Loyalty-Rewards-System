<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factory Rewards</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>Factory Rewards</h1>
        <p>Collect points from product boxes and redeem rewards.</p>
    </div>
</header>
<main class="container">
    <section class="card">
        <h2>Welcome</h2>
        <p>Every eligible product box can contain a unique reward code. Sign in to your
           customer account, enter the code, and collect points.</p>
        <div class="actions">
            <a class="button" href="customer/register.php">Create customer account</a>
            <a class="button button-secondary" href="customer/login.php">Customer login</a>
            <a class="button button-outline" href="admin/login.php">Admin login</a>
        </div>
    </section>
    <section class="card">
        <h2>How it works</h2>
        <ol>
            <li>Create a customer account.</li>
            <li>Find the unique code printed inside an eligible product box.</li>
            <li>Enter the code in your account to earn points (each code can be used once).</li>
            <li>Use your available points to request rewards.</li>
        </ol>
    </section>
</main>
<footer class="container footer"><p>&copy; <?= date('Y') ?> Factory Rewards</p></footer>
</body>
</html>
