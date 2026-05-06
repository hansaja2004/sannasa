<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Fetch categories for dropdown
$cats = $conn->query("SELECT name FROM categories ORDER BY name ASC");
$categories = [];
while ($row = $cats->fetch_assoc()) {
    $categories[] = $row['name'];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $image_url = trim($_POST['image_url']);

    // Handle new/existing category
    $category = $_POST['category'];
    if ($category === '__new__') {
        $category = trim($_POST['new_category']);
        if ($category !== '') {
            // Optionally insert new category into categories table
            $stmt = $conn->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $category);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Insert post
    $stmt = $conn->prepare("INSERT INTO posts (user_id, category, title, content, image_url, timestamp) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("issss", $user_id, $category, $title, $content, $image_url);
    $stmt->execute();
    $new_id = $conn->insert_id;
    $stmt->close();
    header("Location: post.php?id=$new_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Post</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
      padding: 0rem 2.2rem 2rem 2.2rem;
    }
    h2 {
      color: #00a699;
      font-weight: 600;
      margin-bottom: 2rem;
      text-align: center;
    }
    .form-group label {
      font-weight: 500;
      color: #374151;
    }
    .form-control {
      border-radius: 10px;
      border: 1px solid #d1d5db;
      font-size: 1.08rem;
      margin-bottom: 0.5rem;
      box-shadow: none;
      transition: border-color 0.2s;
    }
    .form-control:focus {
      border-color: #00a699;
      box-shadow: 0 0 0 0.15rem rgba(0,166,153,0.08);
    }
    select.form-control {
      cursor: pointer;
    }
    .btn-success {
      background: #00a699;
      border: none;
      border-radius: 30px;
      font-weight: 500;
      font-size: 1.1rem;
      padding: 0.7em 1.5em;
      transition: background 0.2s;
    }
    .btn-success:hover {
      background: #009688;
    }
    .btn-outline-primary {
      border-radius: 30px;
      font-weight: 500;
    }
    .input-group-append .btn {
      border-radius: 0 30px 30px 0 !important;
    }
    .form-text {
      color: #6c757d;
      font-size: 0.97em;
    }
    #new_category {
      margin-top: 0.5rem;
    }
    p {
      color: #6c757d;
      font-size: 0.97em;
      margin-bottom: 0.5rem;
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
        nav{
      background-color:rgb(10, 117, 118) !important;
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
<div class="container mt-4">
  <h2>Create Post</h2>
  <form method="post" class="mx-auto">
    <div class="form-group">
      <label for="title">Title</label>
      <input type="text" name="title" class="form-control" required placeholder="Title">
    </div>
    <div class="form-group">
      
      <label for="category">Category</label>
      <select name="category" id="category" class="form-control" required>
        <option value="">-- Select Category --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
        <option value="other">Other</option>
      </select>
      <input type="text" name="new_category" id="new_category" class="form-control" placeholder="Enter new category" style="display:none;">
      <p>If you select other for categories please send us a request for the following</p>
    </div>
  
    <div class="form-group">
      <label for="content">Content</label>
      <textarea rows="6" name="content" class="form-control" required placeholder="Write your post..."></textarea>
    </div>
    <div class="form-group">
      <label for="image_url">Image URL (optional)</label>
      <input type="url" name="image_url" class="form-control" placeholder="Paste a direct image address (e.g. https://.../image.jpg)">
      <small class="form-text text-muted">Paste a direct image address (e.g. https://.../image.jpg)</small>
    </div>
    <button type="submit" class="btn btn-success btn-block">Post</button>
  </form>
</div>
<script>
document.getElementById('category').addEventListener('change', function() {
  document.getElementById('new_category').style.display = (this.value === '__new__') ? 'block' : 'none';
});
</script>
</body>
</html>
