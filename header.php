<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forum</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    nav{
      background-color: #00a699 !important;
    }
    .logo-container {
            display: flex;
            align-items: center; /* Vertically align SVG and h1 */
        }
        .navbar-brand {
            display: flex; 
            align-items: center;
            text-decoration: none;
            color: white; 
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4" >
<a class="navbar-brand" href="loading.php?redirect=index.php"><img style="width:220px;" src="https://i.ibb.co/NnjdNHb0/Screenshot-2025-05-20-154013.png"></a>
  
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav ml-auto">
      <?php if(isset($_SESSION['user_id'])): ?>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
          <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
        <?php endif; ?>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
<div class="container">
