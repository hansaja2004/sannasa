<?php
require 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id);
        $stmt->fetch();
        header("Location: verify_security_questions.php?user_id=$user_id");
        exit();
    } else {
        $message = "If the email exists, you will be prompted for security questions.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5" style="max-width:400px;">
    <h2>Forgot Password</h2>
    <?php if ($message) echo '<div class="alert alert-info">' . $message . '</div>'; ?>
    <form method="post">
        <div class="form-group">
            <label for="email">Enter your email address</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Continue</button>
    </form>
    <a href="login.php">Back to Login</a>
</div>
</body>
</html>
