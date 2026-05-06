<?php
session_start();
require 'db.php';

// Get the post ID from the URL
$post_id = intval($_GET['id']);

// Fetch the post details
$query = "SELECT * FROM posts WHERE id = $post_id";
$result = $conn->query($query);
$post = $result->fetch_assoc();

// Check if the post exists
if (!$post) {
    die("Post not found.");
}

// Check user permissions
if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $post['user_id'] && (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']))) {
    die("Access denied.");
}

// Delete the post and its replies
$conn->query("DELETE FROM posts WHERE id = $post_id");
$conn->query("DELETE FROM replies WHERE post_id = $post_id"); // Clean up replies

// Redirect to the homepage
header("Location: index.php"); 
exit();
?>
