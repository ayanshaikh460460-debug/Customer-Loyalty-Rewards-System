<?php
/**
 * Central PDO database connection.
 * Set DB_HOST, DB_NAME, DB_USER and DB_PASS as server environment variables,
 * or replace the safe local-development defaults below.
 */

$host = "localhost";
$dbname = "customer_loyalty_rewards";
$username = "root";
$password = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    die("Database Connection Error: " . $e->getMessage());

}
?>