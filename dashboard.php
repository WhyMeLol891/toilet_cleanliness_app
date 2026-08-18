<?php
session_start();
require 'config/db.php'; // Note: ../ because it's inside the admin/ folder

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></p>
        <ul>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="toilet_history.php">Toilet History Log</a></li>
            <li><a href="manage_toilets.php">Manage Toilets</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>