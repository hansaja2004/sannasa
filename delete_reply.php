<?php
session_start();
require 'db.php';

$reply_id = intval($_GET['id']);
$post_id = intval($_GET['post_id']);

// Get reply's author
$result = $conn->query("SELECT user_id FROM replies WHERE id = $reply_id");
$row = $result->fetch_assoc();

if ($row) {
    $reply_user_id = $row['user_id'];

    // Allow if current user is author or admin
    if (
        (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $reply_user_id) ||
        (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])
    ) {
        $conn->query("DELETE FROM replies WHERE id = $reply_id");
    }
}

// Redirect back to post
header("Location: post.php?id=$post_id");
exit();
?>
