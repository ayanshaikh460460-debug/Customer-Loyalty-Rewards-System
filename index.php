<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Loyalty Rewards System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <p class="site-kicker">WELCOME TO</p>
        <h1>Customer Loyalty Rewards System</h1>
        <p>Earn points with every eligible product box and redeem rewards.</p>
    </div>
</header>
<main class="container home-main">
    <section class="card home-hero">
        <div>
            <span class="home-label">CUSTOMER MEMBERSHIP</span>
            <h2>Start collecting rewards today</h2>
            <p>Create your customer account first. Once registered, enter the unique code printed inside an eligible product box to earn loyalty points.</p>
            <div class="actions">
                <a class="button" href="customer/register.php">Register as a Customer</a>
                <a class="button button-secondary" href="customer/login.php">Customer Login</a>
            </div>
            <p class="admin-entry"><a href="admin/login.php">Factory owner / Admin login</a></p>
        </div>
        <aside class="steps-card">
            <h3>How it works</h3>
            <ol>
                <li>Create your account.</li>
                <li>Find the unique reward code inside a product box.</li>
                <li>Submit the code to collect points.</li>
                <li>Redeem your points for available rewards.</li>
            </ol>
        </aside>
    </section>
</main>
<footer class="container footer"><p>&copy; <?= date('Y') ?> Customer Loyalty Rewards System</p></footer>
</body>
</html>
