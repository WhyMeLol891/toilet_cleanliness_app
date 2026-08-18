<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $toiletId = $_POST['toilet_id'];
    $comment = trim($_POST['comment'] ?? '');

    // Prevent double check-in if active session exists for this toilet
    $stmt = $pdo->prepare("SELECT id FROM toilet_sessions WHERE toilet_id = ? AND user_id = ? AND status = 'checked_in'");
    $stmt->execute([$toiletId, $userId]);
    if ($stmt->fetch()) {
        die("Error: You already have an active check-in session for this toilet.");
    }

    // Insert Check-In record
    $stmt = $pdo->prepare("INSERT INTO toilet_sessions (toilet_id, user_id, check_in_time, check_in_comment, status) VALUES (?, ?, NOW(), ?, 'checked_in')");
    $stmt->execute([$toiletId, $userId, $comment]);
    $sessionId = $pdo->lastInsertId();

    // Handle multiple file uploads
    if (!empty($_FILES['photos']['name'][0])) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($_FILES['photos']['tmp_name'] as $key => $tmpName) {
            $fileName = time() . '_' . basename($_FILES['photos']['name'][$key]);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $photoStmt = $pdo->prepare("INSERT INTO session_photos (session_id, photo_type, image_path) VALUES (?, 'check_in', ?)");
                $photoStmt->execute([$sessionId, $targetFilePath]);
            }
        }
    }

    header("Location: dashboard.php?msg=Check-in+successful");
    exit();
}
?>