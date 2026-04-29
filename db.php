<?php
$host = "courses";
$dbname = "z1798610";
$username = "z1798610";
$password = "YOUR_MARIADB_PASSWORD";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
