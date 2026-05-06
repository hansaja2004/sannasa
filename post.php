<?php
session_start();
require 'db.php';

$post_id = intval($_GET['id']);

// Fetch the post and author
$stmt = $conn->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$post) { die("Post not found."); }

// Handle reply submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_reply'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];
    $content = trim($_POST['content']);
    if ($content !== "") {
        $stmt = $conn->prepare("INSERT INTO replies (post_id, user_id, content, timestamp) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $post_id, $user_id, $content);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: post.php?id=$post_id");
    exit();
}

// Fetch replies
$replies = $conn->query("SELECT replies.*, users.username FROM replies JOIN users ON replies.user_id = users.id WHERE replies.post_id = $post_id ORDER BY timestamp ASC");

// Fetch other posts from the same category (excluding current post)
$same_cat_stmt = $conn->prepare("SELECT id, title, image_url FROM posts WHERE category = ? AND id != ? ORDER BY timestamp DESC LIMIT 5");
$same_cat_stmt->bind_param("si", $post['category'], $post_id);
$same_cat_stmt->execute();
$same_cat_posts = $same_cat_stmt->get_result();
$same_cat_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Post</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    nav{
      background-color:rgb(10, 117, 118) !important;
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
<nav class="navbar navbar-expand-lg navbar-dark nev mb-4">
<div class="logo-container">
        <a class="navbar-brand" href="loading.php?redirect=index.php">
            <svg width="50" height="50" viewBox="1900 1000 1200 1000" xmlns="http://www.w3.org/2000/svg" fill="white">
                <path d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
                <path transform="scale(-1,1) translate(-4988,0)" d="M 2988.39 1076.11 c -12.68 5.21 -43.54 17.15 -56.09 22.09 c -11.24 5.16 -43.11 20.34 -54.61 25.52 c -1.27 0.68 -2.56 1.41 -3.83 2.1 c 5.58 -76.5 10.54 -153.05 14.95 -229.62 c -16.5 7.89 -42.29 20.21 -58.77 28.13 c -8.58 4.65 -32.42 20.29 -40.86 24.87 c -113.15 79.61 -198.53 195.19 -244.83 325.82 c -25.28 169.88 -23.19 351.25 -36.42 523.54 c -1.57 10.6 -2.47 21.46 -2.57 32.59 c -0.19 2.14 -0.31 4.33 -0.51 6.47 c 6.05 -16.74 10.94 -37.89 17.81 -54.71 c 18.38 -46.96 49.02 -85.51 86.75 -116.47 c -9.16 137.18 -14.23 274.93 -25.67 407.39 c -0.44 4.3 -0.8 8.62 -1.14 12.95 c -0.51 5.67 -0.98 11.38 -1.51 17.02 c 21.19 -74.65 45.98 -155.18 92.38 -219.07 c 76.48 -111.45 216.76 -172.47 349.89 -154.67 c 21.83 -218.89 41.5 -447.91 55.06 -667.32 l 1.13 -16.54 C 3049.31 1056.38 3018.38 1065.48 2988.39 1076.11 Z M 2510.62 1783.73 c 14.52 -124.14 38.04 -246.88 53.43 -369.51 c 4.67 -40.12 11 -99.31 11.64 -131 c 39.57 -154.49 136.23 -295.38 288.42 -353.48 c -10.23 72.57 -19.91 145.2 -28.64 217.95 c -90.86 54.78 -178.75 131.39 -197.99 239.34 c -11.72 78.93 -19.41 159.5 -25.34 240.48 C 2562.15 1668.63 2524.04 1721.2 2510.62 1783.73 Z M 2833.67 1163.13 c -2.71 22.87 -5.36 45.75 -7.87 68.65 c -12.01 101.7 -22.82 203.51 -31.21 305.57 c -50.44 12.76 -102.1 34.55 -147.57 64.5 c 5.43 -44.77 10.33 -89.73 13.98 -135.26 c 2.12 -25.62 3.46 -51.41 5.17 -77.39 c 7.51 -75.67 59.18 -143 117.6 -190.9 C 2798.79 1185.57 2815.95 1173.92 2833.67 1163.13 Z M 2998.65 1543.18 c -5.34 47.01 -9.85 94.11 -14.47 141.19 c -215.7 0.22 -364.67 158.56 -396.79 361.96 c 15.39 -137.77 37.23 -269.97 54.54 -403.46 c 57.25 -37.3 125.34 -60.5 190.66 -71.44 c 16.53 -143.2 29.55 -286.76 40.19 -430.51 c 3.54 -1.91 7.15 -3.92 10.64 -5.76 c 11.52 -5.18 43.19 -18.95 54.29 -23.72 c 12.37 -4.27 43.09 -14.88 56.13 -19.06 c 20.09 -5.83 40.41 -10.87 60.66 -16.06 C 3033.94 1226.94 3015.12 1392.26 2998.65 1543.18 Z" />
            </svg>
            <h1 style="font-family: Futura, sans-serif; margin-left: 10px;  margin-block-start: 0em;
    margin-block-end: 0em;">Sannasa</h1>
        </a>
    </div><div class="collapse navbar-collapse">
    <ul class="navbar-nav ml-auto">
      <?php if(isset($_SESSION['user_id'])): ?>
        <span class="navbar-text text-white me-3">Welcome, <?php echo $_SESSION['username']; ?></span>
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
  <div class="row">
    <div class="col-md-8">
      <div class="card mb-3">
        <div class="card-body">
          <h2><?= htmlspecialchars($post['title'] ?? 'Post') ?></h2>
          <small>Category: <?= htmlspecialchars($post['category']) ?> | Author: <?= htmlspecialchars($post['username']) ?> | <?= $post['timestamp'] ?></small>
          <?php if (!empty($post['image_url'])): ?>
            <div class="text-center my-3">
              <img src="<?= htmlspecialchars($post['image_url']) ?>" alt="Post image" class="img-fluid rounded shadow" style="max-height:350px;">
            </div>
          <?php endif; ?>
          <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
          <?php
if (
    (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']) || 
    (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])
): ?>
    <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-info">Edit Post</a>
    <a href="delete_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete Post</a>
<?php endif; ?>
        </div>
      </div>
      <h4>Replies</h4>
      <?php while ($r = $replies->fetch_assoc()): ?>
        <div class="card mb-2">
          <div class="card-body">
            <b><?= htmlspecialchars($r['username']) ?>:</b> <?= nl2br(htmlspecialchars($r['content'])) ?>
            <small class="text-muted"><?= $r['timestamp'] ?></small>
            <?php
              $can_manage = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $r['user_id']) ||
                            (isset($_SESSION['is_admin']) && $_SESSION['is_admin']);
            ?>
            <?php if ($can_manage): ?>
              <a href="edit_reply.php?id=<?= $r['id'] ?>&post_id=<?= $post_id ?>" class="btn btn-sm btn-info">Edit</a>
              <a href="delete_reply.php?id=<?= $r['id'] ?>&post_id=<?= $post_id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this reply?')">Delete</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
      <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post" class="mb-3">
          <div class="form-group">
            <label for="replyContent">Add a reply:</label>
            <textarea name="content" id="replyContent" class="form-control" required></textarea>
          </div>
          <button type="submit" name="submit_reply" class="btn btn-primary">Reply</button>
        </form>
      <?php else: ?>
        <div class="alert alert-info">Please <a href="login.php">login</a> to reply.</div>
      <?php endif; ?>
    </div>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">More in <?= htmlspecialchars($post['category']) ?></h5>
          <?php if ($same_cat_posts->num_rows > 0): ?>
            <ul class="list-unstyled">
              <?php while ($p = $same_cat_posts->fetch_assoc()): ?>
                <li class="mb-3">
                  <a href="post.php?id=<?= $p['id'] ?>" class="d-block font-weight-bold"><?= htmlspecialchars($p['title']) ?></a>
                  <?php if (!empty($p['image_url'])): ?>
                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="" class="img-fluid rounded" style="max-height:80px;">
                  <?php endif; ?>
                </li>
              <?php endwhile; ?>
            </ul>
          <?php else: ?>
            <p class="text-muted">No other posts in this category.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<footer class="footer">
    &copy; <?php echo date("Y"); ?> SANNASA . All rights reserved.
</footer>
</body>
</html>
