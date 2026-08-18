<?php
session_start();
require 'config/db.php';

// Access Control: Admins Only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$msg = '';

// Handle Create User & Assign Toilets
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];
    $toilets  = $_POST['toilets'] ?? []; // Array of assigned toilet IDs

    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    if ($stmt->execute([$username, $password, $role])) {
        $userId = $pdo->lastInsertId();

        // Assign toilets if student
        if ($role === 'student' && !empty($toilets)) {
            $assignStmt = $pdo->prepare("INSERT INTO user_toilets (user_id, toilet_id) VALUES (?, ?)");
            foreach ($toilets as $toiletId) {
                $assignStmt->execute([$userId, $toiletId]);
            }
        }
        $msg = "User created successfully.";
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$_GET['delete']]);
    header("Location:manage_users.php");
    exit();
}

// Fetch all toilets and non-admin users
$allToilets = $pdo->query("SELECT * FROM toilets")->fetchAll();
$users = $pdo->query("
    SELECT u.*, GROUP_CONCAT(t.name SEPARATOR ', ') AS assigned_toilets 
    FROM users u
    LEFT JOIN user_toilets ut ON u.id = ut.user_id
    LEFT JOIN toilets t ON ut.toilet_id = t.id
    WHERE u.role = 'student'
    GROUP BY u.id
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Admin Panel - Manage Users</h2>
    <p><a href="dashboard.php">View History Log</a> | <a href="manage_toilets.php">Manage Toilets</a> | <a href="logout.php">Logout</a></p>
    <?php if ($msg): ?><p style="color:green;"><?= $msg ?></p><?php endif; ?>

    <h3>Create Student Account</h3>
    <form method="POST">
        <input type="hidden" name="role" value="student">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Default Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <label>Assign Toilet(s):</label><br>
        <?php foreach ($allToilets as $toilet): ?>
            <input type="checkbox" name="toilets[]" value="<?= $toilet['id'] ?>"> <?= htmlspecialchars($toilet['name']) ?><br>
        <?php endforeach; ?><br>

        <button type="submit" name="create_user">Create Student</button>
    </form>

    <hr>
    <h3>Existing Student Accounts</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Username</th>
            <th>Assigned Toilets</th>
            <th>Action</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['assigned_toilets'] ?? 'None') ?></td>
                <td><a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete user?')">Delete</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>