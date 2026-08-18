<?php
// Adjust the path to db.php if it's not in a config/ folder
require 'config/db.php';

// Plain text passwords
$adminPass = 'admin123';
$studentPass = 'student123';

// Generate valid hashes
$adminHash = password_hash($adminPass, PASSWORD_DEFAULT);
$studentHash = password_hash($studentPass, PASSWORD_DEFAULT);

try {
    // Insert/Update Admin
    $stmt = $pdo->prepare("
        INSERT INTO users (id, username, password, role) 
        VALUES (1, 'admin', ?, 'admin')
        ON DUPLICATE KEY UPDATE password = VALUES(password)
    ");
    $stmt->execute([$adminHash]);

    // Insert/Update Student
    $stmt = $pdo->prepare("
        INSERT INTO users (id, username, password, role) 
        VALUES (2, 'Ali', ?, 'student')
        ON DUPLICATE KEY UPDATE password = VALUES(password)
    ");
    $stmt->execute([$studentHash]);

    echo "<h2 style='color:green;'>Users Configured Successfully!</h2>";
    echo "<p><strong>Admin:</strong> admin | admin123</p>";
    echo "<p><strong>Student:</strong> Ali | student123</p>";
    echo "<p><a href='index.php'>Go to Login</a></p>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>