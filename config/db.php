<?php
$host = 'localhost';
$db   = 'synergy1_derricklim_toilet_cleanliness';
$user = 'synergy1_yenping';
$pass = 'R.zb0ZwEuGZ}*fW2';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>