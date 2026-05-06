<?php
require 'db.php';
session_start();
if (!isset($_SESSION['reset_user_id'])) {
    header('Location: forgot_password.php');
    exit();
}
$user_id = $_SESSION['reset_user_id'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $pw_policy = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/';
    if (!preg_match($pw_policy, $password)) {
        $message = "Password must be at least 8 characters, contain 1 uppercase, 1 lowercase, 1 number, and 1 symbol (!@#$%^&*).";
    } else {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $conn->query("UPDATE users SET password = '$password_hash' WHERE id = $user_id");
        unset($_SESSION['reset_user_id']);
        $message = "Your password has been reset. <a href='login.php'>Login</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5" style="max-width:400px;">
    <h2>Set New Password</h2>
    <?php if ($message) echo '<div class="alert alert-info">' . $message . '</div>'; ?>
    <?php if (!$message): ?>
    <form method="post">
        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
            <small class="form-text text-muted">Must contain at least 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 symbol (!@#$%^&*).</small>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
