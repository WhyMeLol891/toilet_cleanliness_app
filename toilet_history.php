<?php
session_start();
require 'config/db.php';

// Ensure user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$toilet_id = $_GET['toilet_id'] ?? $_GET['id'] ?? null;

try {
    if ($toilet_id) {
        // Fetch history for a specific toilet
        $stmt = $pdo->prepare("
            SELECT ts.*, u.username 
            FROM toilet_sessions ts 
            LEFT JOIN users u ON ts.user_id = u.id 
            WHERE ts.toilet_id = ? 
            ORDER BY ts.id DESC
        ");
        $stmt->execute([$toilet_id]);
    } else {
        // Fetch history for ALL toilets
        $stmt = $pdo->query("
            SELECT ts.*, u.username 
            FROM toilet_sessions ts 
            LEFT JOIN users u ON ts.user_id = u.id 
            ORDER BY ts.id DESC
        ");
    }
    $history = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database Query Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toilet History - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Toilet Usage History</h2>
        <p>
            <a href="manage_users.php">Manage Users</a> | 
            <a href="manage_toilets.php">Manage Toilets</a> | 
            <a href="logout.php">Logout</a>
        </p>
        <hr>

        <?php if (empty($history)): ?>
            <div class="alert-error">No history logs found in the system.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Session ID</th>
                        <th>User</th>
                        <th>Toilet ID</th>
                        <th>Check-In Time</th>
                        <th>Check-Out Time</th>
                        <th>Status / Cleanliness</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['username'] ?? $row['user_id'] ?? 'Unknown') ?></td>
                            <td><?= htmlspecialchars($row['toilet_id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['check_in_time'] ?? $row['created_at'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($row['check_out_time'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($row['status'] ?? $row['cleanliness_rating'] ?? 'Completed') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</body>
</html>