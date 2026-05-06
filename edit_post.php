<?php
session_start();
require 'db.php';

$id = intval($_GET['id']); // Ensure it's an integer

// Fetch the post from the database to get the user_id
$result = $conn->query("SELECT user_id FROM posts WHERE id = $id");
$post = $result->fetch_assoc();

if (!$post) {
    die("Post not found.");
}

// Check if the current user is the author or an admin
if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $post['user_id'] && (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']))) {
    die("Access denied.");
}

// Fetch all categories for the dropdown
$cat_result = $conn->query("SELECT name FROM categories ORDER BY name ASC");
$categories = [];
while ($cat_row = $cat_result->fetch_assoc()) {
    $categories[] = $cat_row['name'];
}

// Fetch existing post content
$result = $conn->query("SELECT title, content, image_url, category FROM posts WHERE id = $id");
$row = $result->fetch_assoc();
$title = $row['title'];
$content = $row['content'];
$image_url = $row['image_url'];
$category = $row['category'];

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $new_title = trim($conn->real_escape_string($_POST['title']));
    $new_content = trim($conn->real_escape_string($_POST['content']));
    $new_image_url = trim($conn->real_escape_string($_POST['image_url']));
    $new_category = $conn->real_escape_string($_POST['category']);

    // Validate the inputs
    if (empty($new_title) || empty($new_content)) {
        die("Title and Content are required.");
    }

    // Update the post in the database
    $conn->query("UPDATE posts SET title = '$new_title', content = '$new_content', image_url = '$new_image_url', category = '$new_category' WHERE id = $id");

    // Redirect after update
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Post</h2>
    <form method="post" class="w-75 mx-auto">
        <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>"<?= $cat == $category ? ' selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Title</label>
            <textarea name="title" class="form-control" required><?= htmlspecialchars($title) ?></textarea>
        </div>
        <div class="form-group">
            <label>Content</label>
            <textarea rows="7" name="content" class="form-control" required><?= htmlspecialchars($content) ?></textarea>
        </div>
        <div class="form-group">
            <label>Image URL</label>
            <textarea name="image_url" class="form-control"><?= htmlspecialchars($image_url) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
