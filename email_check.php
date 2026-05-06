<?php
require 'db.php';

$email = trim($_POST['email'] ?? '');

// Check if email is valid
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "invalid";
    exit;
}

// Query to check if email exists
$result = $conn->query("SELECT id FROM users WHERE email = '$email'");

if ($result && $result->num_rows > 0) {
    echo "taken";
} else {
    echo "ok";
}
?>
