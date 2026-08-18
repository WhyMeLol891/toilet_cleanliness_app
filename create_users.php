<?php
require 'config/db.php';

// Plain text passwords you want to set
$adminUser = 'admin';
$adminPass = 'admin123';

$studentUser = 'Ali';
$studentPass = 'student123';

// Hash passwords using PHP's native algorithm
$adminHash   = password_hash($adminPass, PASSWORD_DEFAULT);
$studentHash = password_hash($studentPass, PASSWORD_DEFAULT);

try {
    // Insert or update Admin
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, role) 
        VALUES (?, ?, 'admin') 
        ON DUPLICATE KEY UPDATE password = VALUES(password)
    ");
    $stmt->execute([$adminUser, $adminHash]);

    // Insert or update Student
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, role) 
        VALUES (?, ?, 'student') 
        ON DUPLICATE KEY UPDATE password = VALUES(password)
    ");
    $stmt->execute([$studentUser, $studentHash]);

    echo "<h3 style='color:green;'>Users created/updated successfully!</h3>";
    echo "<p><strong>Admin Login:</strong> admin / admin123</p>";
    echo "<p><strong>Student Login:</strong> Ali / student123</p>";
    echo "<p><a href='index.php'>Go to Login Page</a></p>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>