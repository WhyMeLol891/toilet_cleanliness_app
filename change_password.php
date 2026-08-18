<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$newPassword, $_SESSION['user_id']]);
    $message = "Password updated successfully.";
}
?>
<!DOCTYPE html>
<html>
<head><title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h3>Change Password</h3>
    <?php if ($message): ?><p style="color:green;"><?= $message ?></p><?php endif; ?>
    <form method="POST">
        <label>New Password:</label><br>
        <input type="password" name="password" required minlength="6"><br><br>
        <button type="submit">Update Password</button>
    </form>
    <p><a href="student_dashboard.php">Back to Dashboard</a></p>
</body>
</html>