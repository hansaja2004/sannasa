<?php
require 'db.php';
$user_id = intval($_GET['user_id'] ?? 0);
if (!$user_id) die("Invalid request.");
$message = '';
$stmt = $conn->prepare("SELECT security_q1, security_q2, security_q3, failed_security_attempts, security_lock_until FROM users WHERE id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($q1, $q2, $q3, $failed, $lock_until);
$stmt->fetch();
$stmt->close();
$locked = $lock_until && strtotime($lock_until) > time();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$locked) {
    $a1 = trim(strtolower($_POST['security_a1']));
    $a2 = trim(strtolower($_POST['security_a2']));
    $a3 = trim(strtolower($_POST['security_a3']));
    $stmt = $conn->prepare("SELECT security_a1, security_a2, security_a3 FROM users WHERE id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($ha1, $ha2, $ha3);
    $stmt->fetch();
    $stmt->close();
    $ok = password_verify($a1, $ha1) && password_verify($a2, $ha2) && password_verify($a3, $ha3);
    if ($ok) {
        $conn->query("UPDATE users SET failed_security_attempts = 0, security_lock_until = NULL WHERE id = $user_id");
        session_start();
        $_SESSION['reset_user_id'] = $user_id;
        header("Location: reset_password.php");
        exit();
    } else {
        $failed++;
        if ($failed >= 3) {
            $lock_until = date('Y-m-d H:i:s', time() + 900); // 15 min
            $conn->query("UPDATE users SET failed_security_attempts = $failed, security_lock_until = '$lock_until' WHERE id = $user_id");
            $message = "Too many failed attempts. Please try again after 15 minutes.";
        } else {
            $conn->query("UPDATE users SET failed_security_attempts = $failed WHERE id = $user_id");
            $message = "Incorrect answers. Attempts left: " . (3 - $failed);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Security Questions</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5" style="max-width:500px;">
    <h2>Answer Security Questions</h2>
    <?php if ($locked): ?>
        <div class="alert alert-danger">Too many failed attempts. Please try again after 15 minutes.</div>
    <?php elseif ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    <?php if (!$locked): ?>
    <form method="post">
        <div class="form-group">
            <label><?= htmlspecialchars($q1) ?></label>
            <input type="text" name="security_a1" class="form-control" required>
        </div>
        <div class="form-group">
            <label><?= htmlspecialchars($q2) ?></label>
            <input type="text" name="security_a2" class="form-control" required>
        </div>
        <div class="form-group">
            <label><?= htmlspecialchars($q3) ?></label>
            <input type="text" name="security_a3" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Verify</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
