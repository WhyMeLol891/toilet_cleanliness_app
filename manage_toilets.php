<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Add Toilet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_toilet'])) {
    $stmt = $pdo->prepare("INSERT INTO toilets (name, location_details) VALUES (?, ?)");
    $stmt->execute([trim($_POST['name']), trim($_POST['location'])]);
}

// Delete Toilet
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM toilets WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_toilets.php");
    exit();
}

$toilets = $pdo->query("SELECT * FROM toilets")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Toilets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Admin Panel - Manage Toilets</h2>
    <p><a href="manage_users.php">Manage Users</a> | <a href="logout.php">Logout</a></p>

    <h3>Add New Toilet</h3>
    <form method="POST">
        <label>Toilet Name / Number:</label><br>
        <input type="text" name="name" required><br><br>
        <label>Location Details:</label><br>
        <input type="text" name="location"><br><br>
        <button type="submit" name="add_toilet">Add Toilet</button>
    </form>

    <hr>
    <h3>Toilet Directory</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>ID</th><th>Toilet Name</th><th>Location</th><th>Action</th></tr>
        <?php foreach ($toilets as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= htmlspecialchars($t['name']) ?></td>
                <td><?= htmlspecialchars($t['location_details']) ?></td>
                <td><a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Delete toilet?')">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    </class>
</body>
</html>