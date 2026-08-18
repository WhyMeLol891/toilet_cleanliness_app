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

    // Rule: Must have an active Check-In session to proceed
    $stmt = $pdo->prepare("SELECT id FROM toilet_sessions WHERE toilet_id = ? AND user_id = ? AND status = 'checked_in' ORDER BY check_in_time DESC LIMIT 1");
    $stmt->execute([$toiletId, $userId]);
    $session = $stmt->fetch();

    if (!$session) {
        die("Error: No active check-in found for this toilet. You must check in first.");
    }

    $sessionId = $session['id'];

    // Update Session to Completed
    $stmt = $pdo->prepare("UPDATE toilet_sessions SET check_out_time = NOW(), check_out_comment = ?, status = 'completed' WHERE id = ?");
    $stmt->execute([$comment, $sessionId]);

    // Handle multiple Check-Out photos
    if (!empty($_FILES['photos']['name'][0])) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($_FILES['photos']['tmp_name'] as $key => $tmpName) {
            $fileName = time() . '_out_' . basename($_FILES['photos']['name'][$key]);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $photoStmt = $pdo->prepare("INSERT INTO session_photos (session_id, photo_type, image_path) VALUES (?, 'check_out', ?)");
                $photoStmt->execute([$sessionId, $targetFilePath]);
            }
        }
    }

    header("Location: dashboard.php?msg=Check-out+completed");
    exit();
}
?>