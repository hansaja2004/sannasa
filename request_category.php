<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Handle category request form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['requested_name'])) {
    $user_id = $_SESSION['user_id'];
    $requested_name = trim($_POST['requested_name']);

    // Escape user input to prevent SQL injection
    $requested_name = $conn->real_escape_string($requested_name);

    // Insert requested category into the database
    $query = "INSERT INTO category_requests (user_id, requested_name) VALUES ($user_id, '$requested_name')";
    $conn->query($query);

    // Redirect with success message
    header("Location: index.php?msg=requested");
    exit();
}
?>
