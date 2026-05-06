<?php
session_start();
require 'db.php';

$id = intval($_GET['id']);  // The ID of the reply being edited
$post_id = intval($_GET['post_id']);  // The post ID for redirection after saving

// Fetch reply to check permissions and get content
$stmt = $conn->prepare("SELECT user_id, content FROM replies WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($reply_user_id, $content);
$stmt->fetch();
$stmt->close();

// Check if the logged-in user is the reply owner or an admin
if (!((isset($_SESSION['user_id']) && $_SESSION['user_id'] == $reply_user_id) ||
    (isset($_SESSION['is_admin']) && $_SESSION['is_admin']))) {
    die("Access denied.");
}

// If the form is submitted, update the reply
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_content = trim($_POST['content']);
    
    // Update the reply content in the database
    $stmt = $conn->prepare("UPDATE replies SET content=? WHERE id=?");
    $stmt->bind_param("si", $new_content, $id);
    $stmt->execute();
    
    // Redirect back to the post after updating
    header("Location: post.php?id=$post_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reply</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Reply</h2>
        <form method="post" class="w-75 mx-auto mt-4">
            <div class="form-group">
                <label for="content">Reply Content</label>
                <textarea name="content" class="form-control" required><?= htmlspecialchars($content) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="post.php?id=<?= $post_id ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
