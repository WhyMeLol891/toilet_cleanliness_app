<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Get assigned toilets
$stmt = $pdo->prepare("
    SELECT t.* FROM toilets t 
    JOIN user_toilets ut ON t.id = ut.toilet_id 
    WHERE ut.user_id = ?
");
$stmt->execute([$userId]);
$assignedToilets = $stmt->fetchAll();

// Auto-select toilet if only 1 is assigned
$selectedToiletId = $_GET['toilet_id'] ?? ($count = count($assignedToilets) === 1 ? $assignedToilets[0]['id'] : null);

// Check if student has an active check-in for selected toilet
$activeSession = null;
if ($selectedToiletId) {
    $stmt = $pdo->prepare("SELECT * FROM toilet_sessions WHERE toilet_id = ? AND user_id = ? AND status = 'checked_in'");
    $stmt->execute([$selectedToiletId, $userId]);
    $activeSession = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head><title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Student Dashboard</h2>
    <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | <a href="change_password.php">Change Password</a> | <a href="logout.php">Logout</a></p>

    <h3>Select Toilet</h3>
    <?php if (count($assignedToilets) > 1): ?>
        <form method="GET">
            <select name="toilet_id" onchange="this.form.submit()">
                <option value="">-- Choose Assigned Toilet --</option>
                <?php foreach ($assignedToilets as $toilet): ?>
                    <option value="<?= $toilet['id'] ?>" <?= $selectedToiletId == $toilet['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($toilet['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    <?php elseif (count($assignedToilets) === 1): ?>
        <p>Assigned Toilet: <strong><?= htmlspecialchars($assignedToilets[0]['name']) ?></strong></p>
    <?php else: ?>
        <p>No toilets assigned. Please contact the administrator.</p>
    <?php endif; ?>

    <hr>

    <?php if ($selectedToiletId): ?>
        <h3>Action Panel</h3>
        <?php if (!$activeSession): ?>
            <!-- SHOW CHECK-IN FORM -->
            <h4>Check-In</h4>
            <form action="checkin.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="toilet_id" value="<?= $selectedToiletId ?>">
                <label>Upload Before Photos:</label><br>
                <input type="file" name="photos[]" multiple accept="image/*" required><br><br>
                <label>Check-in Comment:</label><br>
                <textarea name="comment" placeholder="e.g., Floor wet, rubbish bin full"></textarea><br><br>
                <button type="submit">Submit Check-In</button>
            </form>
        <?php else: ?>
            <!-- SHOW CHECK-OUT FORM (Rule Enforced: Cannot Check-Out without Active Check-In) -->
            <h4>Check-Out</h4>
            <p><em>Active session started at: <?= $activeSession['check_in_time'] ?></em></p>
            <form action="checkout.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="toilet_id" value="<?= $selectedToiletId ?>">
                <label>Upload After Photos:</label><br>
                <input type="file" name="photos[]" multiple accept="image/*" required><br><br>
                <label>Check-out Comment:</label><br>
                <textarea name="comment" placeholder="e.g., Cleaned floor, emptied bin"></textarea><br><br>
                <button type="submit">Submit Check-Out</button>
            </form>
        <?php endif; ?>

        <br><hr>
        <p><a href="toilet_history.php?toilet_id=<?= $selectedToiletId ?>">View Shared History for this Toilet</a></p>
    <?php endif; ?>
        </div>
</body>
</html>