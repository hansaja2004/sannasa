<?php
session_start();
require 'db.php';

// Pagination, filtering, and search
$posts_per_page = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $posts_per_page;
$category_filter = isset($_GET['category']) ? $_GET['category'] : "";
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Build SQL for posts (No SQL injection protection)
$sql = "SELECT posts.*, users.username, posts.image_url FROM posts JOIN users ON posts.user_id = users.id";
if ($category_filter) {
    $sql .= " WHERE category = '$category_filter'";
}
if ($search) {
    $sql .= ($category_filter ? " AND" : " WHERE") . " (title LIKE '%$search%' OR content LIKE '%$search%')";
}
$sql .= " ORDER BY timestamp DESC LIMIT $posts_per_page OFFSET $offset";
$result = $conn->query($sql);
$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

// For pagination count
$count_sql = "SELECT COUNT(*) as cnt FROM posts";
if ($category_filter) {
    $count_sql .= " WHERE category = '$category_filter'";
}
if ($search) {
    $count_sql .= ($category_filter ? " AND" : " WHERE") . " (title LIKE '%$search%' OR content LIKE '%$search%')";
}
$count_result = $conn->query($count_sql);
$total_posts = $count_result->fetch_assoc()['cnt'];
$total_pages = ceil($total_posts / $posts_per_page);

// Fetch all categories for sidebar with post count
$cats = $conn->query("SELECT category, COUNT(*) as post_count FROM posts GROUP BY category ORDER BY category ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sannasa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Updated Color Palette */
        :root {
            --primary: #007bff; /* Bootstrap primary */
            --secondary: #6c757d; /* Bootstrap secondary */
            --success: #28a745; /* Bootstrap success */
            --info: #17a2b8; /* Bootstrap info */
            --warning: #ffc107; /* Bootstrap warning */
            --danger: #dc3545; /* Bootstrap danger */
            --light: #f8f9fa; /* Bootstrap light */
            --dark: #343a40; /* Bootstrap dark */
            --brand-color: #00a699; /* A teal-like brand color */
            --text-primary: #212529;
            --text-secondary: #6c757d;
            --border-color: #dee2e6;
            --bg-light: #e9ecef;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            color: var(--text-primary);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding-bottom: 60px; /* Adjust for footer height */
            box-sizing: border-box;
        }

        .nave {
            background-color: var(--brand-color) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: white !important;
            margin-left: 1rem;
            transition: opacity 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            opacity: 0.8;
        }

        .navbar-text {
            color: white !important;
        }

        .container {
            flex-grow: 1;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            overflow: hidden; /* For rounded corners on images */
            transition: transform 0.3s ease-in-out;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .list-group-item {
            border: none;
            padding: 0.75rem 1rem;
            background-color: transparent;
        }

        .list-group-item:hover {
            background-color: var(--bg-light);
            border-radius: 4px;
        }

        .list-group-item a {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .list-group-item a:hover {
            color: var(--brand-color);
        }

        .btn-success {
            background-color: var(--success);
            border-color: var(--success);
        }

       

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .input-group-text {
            background-color: var(--bg-light);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }

        .form-control {
            border: 1px solid var(--border-color);
            border-radius: 4px;
        }

        .form-control:focus {
            border-color: var(--brand-color);
            box-shadow: 0 0 0 0.2rem rgba(var(--brand-color-rgb), 0.25);
        }

        .card-img {
            border-radius: 8px 8px 0 0;
            object-fit: cover;
            height: 100%;
        }

        .card-body h4 a {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .card-body h4 a:hover {
            color: var(--brand-color);
        }

        .card-body small {
            color: var(--text-secondary);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--brand-color);
            border-color: var(--brand-color);
            color: white;
        }

        .pagination .page-link {
            color: var(--brand-color);
            border: 1px solid var(--border-color);
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        .pagination .page-link:hover {
            background-color: var(--bg-light);
            color: var(--brand-color);
            border-color: var(--brand-color);
        }
        /* Remove hover zoom from category cards, only apply to post cards */
        .card:hover {
            /* No zoom for all cards by default */
        }
        .postcard-clickable.card:hover {
            transform: scale(1.05);
            box-shadow: 0px 0px 1px 1px #0ff;
        }
 
   .postcard-clickable {
    cursor: pointer;
   }
        .footer {
            background-color: var(--bg-light);
            color: var(--text-secondary);
            text-align: center;
            padding: 1.5rem 0;
            left: 0;
            bottom: 0;
            width: 100%;
            box-sizing: border-box;
            border-top: 1px solid var(--border-color);
        }

        /* Link Hover Effect (Adjusted) */
        .linkEffect {
            display: inline-block;
            position: relative;
            text-decoration: none;
            color: inherit; /* Inherit color from parent */
            transition: color 0.3s ease;
        }

        .linkEffect--rightToLeft::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -2px; /* Adjust position */
            right: 100%;
            background-color: var(--brand-color); /* Use brand color */
            transition: width 0.3s ease, right 0.3s ease;
        }

        .linkEffect--rightToLeft:hover {
            color: var(--brand-color); /* Change text color on hover */
        }

        .linkEffect--rightToLeft:hover::after {
            width: 100%;
            right: 0;
        }

        .list-group-item.category-clickable {
            border-radius: 0 !important;
            cursor: pointer;
            transition: background 0.2s;
        }
        .list-group-item.category-clickable:hover {
            background: var(--bg-light);
        }
        .list-group-item.category-clickable.active {
            background-color: var(--brand-color);
            color: #fff;
            font-weight: bold;
        }
        .list-group-item.category-clickable.active .linkEffect {
            color: #fff !important;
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
        h1 {
            font-family: Futura, sans-serif;
            margin-left: 10px; /* Add some space between the SVG and the text */
        }
        .logo-anim {
      opacity: 0;
      transform: translateY(40px) scale(0.95);
      animation: logoFadeIn 1.2s cubic-bezier(.4,2,.6,1) 0.2s forwards;
    }
    @keyframes logoFadeIn {
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    </style>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4 nave">
<div class="logo-container">
        <a class="navbar-brand" href="loading.php?redirect=index.php">
            <svg width="50" height="50" viewBox="1900 1000 1200 1000" xmlns="http://www.w3.org/2000/svg" fill="white">
                <path d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
                <path transform="scale(-1,1) translate(-4988,0)" d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
            </svg>
            <h1 style="font-family: Futura, sans-serif; margin-left: 10px;  margin-block-start: 0em;
    margin-block-end: 0em;">Sannasa</h1>
        </a>
    </div>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="navbar-text text-white me-3 " style="font-weight: bold;">Welcome, <?php echo $_SESSION['username']; ?></span>
                <li class="nav-item "><a class="nav-link" href="logout.php">Logout</a></li>
                <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li>
                <?php endif; ?>
            <?php else: ?>
               <li class="nav-item">
  <a class="nav-link btn btn-outline-light rounded-pill px-3" href="login.php">Login</a>
 </li>
 <li class="nav-item">
  <a class="nav-link btn btn-primary rounded-pill px-3" href="register.php">Register</a>
 </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Categories</h5>
                    <ul class="list-group mb-3">
    <li class="list-group-item category-clickable<?= !isset($_GET['category']) ? ' active' : '' ?>" onclick="window.location.href='index.php'">
        <span class="linkEffect linkEffect--rightToLeft">All</span>
    </li>
    <?php while ($cat = $cats->fetch_assoc()): ?>
        <li class="list-group-item category-clickable<?= (isset($_GET['category']) && $_GET['category'] === $cat['category'] ? ' active' : '') ?>" onclick="window.location.href='index.php?category=<?= urlencode($cat['category']) ?>'">
            <span class="linkEffect linkEffect--rightToLeft"><?= htmlspecialchars($cat['category']) ?></span>
            <span class="badge badge-primary badge-pill float-right"><?= $cat['post_count'] ?></span>
        </li>
    <?php endwhile; ?>
</ul>
                    <form method="post" action="request_category.php">
                        <div class="input-group">
                            <input type="text" name="requested_name" class="form-control" placeholder="Request new category">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary " type="submit">Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <form method="get" class="mb-3">
                <div class="input-group">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="create_post.php" class="btn btn-success rounded-pill mr-2">Create Post</a>
                    <?php endif; ?>
                    <input type="text" name="search" class=" rounded-pill form-control" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
                    <div class="pr-2">

                    </div>
                    <div class="input-group-append">
                        <button class="btn btn-primary rounded-pill " type="submit">Search</button>
                    </div>
                </div>
            </form>

            <?php foreach ($posts as $post): ?>
                <div class="card mb-3 postcard-clickable" onclick="window.location.href='loading.php?redirect=post.php?id=<?= $post['id'] ?>'">
                    <div class="row no-gutters">
                        <?php if (!empty($post['image_url'])): ?>
                            <div class="col-md-4">
                                <img src="<?= htmlspecialchars($post['image_url']) ?>" class="card-img" alt="Post image">
                            </div>
                            <div class="col-md-8">
                        <?php else: ?>
                            <div class="col-md-12">
                        <?php endif; ?>
                            <div class="card-body">
                                <h4>
                                    <span class="linkEffect linkEffect--rightToLeft">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </span>
                                </h4>
                                <small class="text-muted">
                                    Category: <a class="linkEffect linkEffect--rightToLeft" href="index.php?category=<?= urlencode($post['category']) ?>"><?= htmlspecialchars($post['category']) ?></a> |
                                    Author: <?= htmlspecialchars($post['username']) ?> |
                                    <?= date("F j, Y", strtotime($post['timestamp'])) ?>
                                </small>
                                <p class="card-text mt-2"><?= htmlspecialchars(mb_substr($post['content'], 0, 120)) ?>...</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <nav>
                <ul class="pagination">
                    <?php for ($i=1; $i<=$total_pages; $i++): ?>
                        <li class="page-item<?= $i == $page ? ' active' : '' ?>">
                            <a class="page-link linkEffect linkEffect--rightToLeft" href="?page=<?= $i ?><?= $category_filter ? '&category='.urlencode($category_filter) : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>

        </div>
    </div>
</div>
<footer class="footer">
    &copy; <?php echo date("Y"); ?> SANNASA . All rights reserved.
</footer>
<!-- Add Bootstrap JS for navbar toggling -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>