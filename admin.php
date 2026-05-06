<?php
require 'header.php';
require 'db.php';

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die("Access denied");
}

// Handle actions (delete, promote, approve, reject)
if (isset($_GET['delete_user'])) {
    $user_id = intval($_GET['delete_user']);
    $conn->query("DELETE FROM users WHERE id = " . $user_id);
    header("Location: admin.php");
    exit();
}

if (isset($_GET['promote_user'])) {
    $user_id = intval($_GET['promote_user']);
    $conn->query("UPDATE users SET is_admin = 1 WHERE id = " . $user_id);
    header("Location: admin.php");
    exit();
}

if (isset($_GET['approve_category'])) {
    $req_id = intval($_GET['approve_category']);
    $req_result = $conn->query("SELECT * FROM category_requests WHERE id = " . $req_id);
    if ($req_result) {
        $req = $req_result->fetch_assoc();
        if ($req) {
            $escaped_name = $conn->real_escape_string($req['requested_name']);
            $conn->query("INSERT INTO categories (name) VALUES ('" . $escaped_name . "')");
            $conn->query("UPDATE category_requests SET status='approved' WHERE id = " . $req_id);
        }
    }
    header("Location: admin.php");
    exit();
}

if (isset($_GET['reject_category'])) {
    $req_id = intval($_GET['reject_category']);
    $conn->query("UPDATE category_requests SET status='rejected' WHERE id = " . $req_id);
    header("Location: admin.php");
    exit();
}

// Fetch data
$users = $conn->query("SELECT * FROM users ORDER BY is_admin DESC, username ASC");
$cat_reqs = $conn->query("SELECT cr.*, u.username FROM category_requests cr JOIN users u ON cr.user_id = u.id WHERE cr.status='pending' ORDER BY cr.id DESC");
$posts = $conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY timestamp DESC");
$replies = $conn->query("SELECT replies.*, users.username FROM replies JOIN users ON replies.user_id = users.id ORDER BY timestamp DESC");

//Count
$user_count = $users->num_rows;
$post_count = $posts->num_rows;
$reply_count = $replies->num_rows;

// Prepare data for charts
// 1. Posts & Replies per day (last 7 days)
$days = [];
$posts_per_day = [];
$replies_per_day = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i days"));
    $days[] = $day;
    $posts_per_day[] = $conn->query("SELECT COUNT(*) as cnt FROM posts WHERE DATE(timestamp) = '$day'")->fetch_assoc()['cnt'];
    $replies_per_day[] = $conn->query("SELECT COUNT(*) as cnt FROM replies WHERE DATE(timestamp) = '$day'")->fetch_assoc()['cnt'];
}
// 2. Post distribution by category
$cat_labels = [];
$cat_counts = [];
$cat_query = $conn->query("SELECT category, COUNT(*) as cnt FROM posts GROUP BY category");
while ($row = $cat_query->fetch_assoc()) {
    $cat_labels[] = $row['category'];
    $cat_counts[] = $row['cnt'];
}
?>

<div class="container mt-5">
    <h2 class="mb-4">Admin Dashboard</h2>

    <nav class="mb-4 " style="background-color:rgb(202, 213, 214) !important;">
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <a class="nav-item nav-link active" id="nav-overview-tab" data-toggle="tab" href="#nav-overview" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</a>
            <a class="nav-item nav-link" id="nav-users-tab" data-toggle="tab" href="#nav-users" role="tab" aria-controls="nav-users" aria-selected="false">Users</a>
            <a class="nav-item nav-link" id="nav-categories-tab" data-toggle="tab" href="#nav-categories" role="tab" aria-controls="nav-categories" aria-selected="false">Category Requests</a>
            <a class="nav-item nav-link" id="nav-posts-tab" data-toggle="tab" href="#nav-posts" role="tab" aria-controls="nav-posts" aria-selected="false">Posts</a>
            <a class="nav-item nav-link" id="nav-replies-tab" data-toggle="tab" href="#nav-replies" role="tab" aria-controls="nav-replies" aria-selected="false">Replies</a>
        </div>
    </nav>

    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-overview" role="tabpanel" aria-labelledby="nav-overview-tab">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text"><?= $user_count ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Total Posts</h5>
                            <p class="card-text"><?= $post_count ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Total Replies</h5>
                            <p class="card-text"><?= $reply_count ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4 justify-content-center">
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <h5 class="card-title">Forum Overview</h5>
                            <canvas id="overviewChart" width="250" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <h5 class="card-title">Posts & Replies (Last 7 Days)</h5>
                            <canvas id="trendChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <h5 class="card-title">Posts by Category</h5>
                            <canvas id="catChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-users" role="tabpanel" aria-labelledby="nav-users-tab">
            <h3>Users</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= $u['is_admin'] ? "Admin" : "User" ?></td>
                                <td>
                                    <?php if (!$u['is_admin']): ?>
                                        <a href="?promote_user=<?= $u['id'] ?>" class="btn btn-sm btn-info">Promote</a>
                                    <?php endif; ?>
                                    <a href="?delete_user=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-categories" role="tabpanel" aria-labelledby="nav-categories-tab">
            <h3>Category Requests</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>User</th>
                            <th>Requested Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($cr = $cat_reqs->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($cr['username']) ?></td>
                                <td><?= htmlspecialchars($cr['requested_name']) ?></td>
                                <td>
                                    <a href="?approve_category=<?= $cr['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                    <a href="?reject_category=<?= $cr['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-posts" role="tabpanel" aria-labelledby="nav-posts-tab">
            <h3>Posts</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Category</th>
                            <th>Content</th>
                            <th>Author</th>
                            <th>Posted On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($post = $posts->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($post['category']) ?></td>
                                <td><?= htmlspecialchars($post['content']) ?></td>
                                <td><?= htmlspecialchars($post['username']) ?></td>
                                <td><?= $post['timestamp'] ?></td>
                                <td>
                                    <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                    <a href="delete_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-replies" role="tabpanel" aria-labelledby="nav-replies-tab">
            <h3>Replies</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Post ID</th>
                            <th>Content</th>
                            <th>Author</th>
                            <th>Replied On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($reply = $replies->fetch_assoc()): ?>
                            <tr>
                                <td><?= $reply['post_id'] ?></td>
                                <td><?= htmlspecialchars($reply['content']) ?></td>
                                <td><?= htmlspecialchars($reply['username']) ?></td>
                                <td><?= $reply['timestamp'] ?></td>
                                <td>
                                    <a href="edit_reply.php?id=<?= $reply['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                    <a href="delete_reply.php?id=<?= $reply['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this reply?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Doughnut chart
    var ctx = document.getElementById('overviewChart').getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Users', 'Posts', 'Replies'],
        datasets: [{
          data: [<?= (int)$user_count ?>, <?= (int)$post_count ?>, <?= (int)$reply_count ?>],
          backgroundColor: ['#007bff', '#28a745', '#ffc107'],
        }]
      },
      options: {
        responsive: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
    // Bar chart: Posts & Replies per day
    var trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($days) ?>,
        datasets: [
          {
            label: 'Posts',
            data: <?= json_encode($posts_per_day) ?>,
            backgroundColor: '#007bff',
          },
          {
            label: 'Replies',
            data: <?= json_encode($replies_per_day) ?>,
            backgroundColor: '#ffc107',
          }
        ]
      },
      options: {
        responsive: false,
        plugins: {
          legend: { position: 'top' }
        },
        scales: {
          x: { title: { display: true, text: 'Date' } },
          y: { title: { display: true, text: 'Count' }, beginAtZero: true }
        }
      }
    });
    // Pie chart: Posts by Category
    var catCtx = document.getElementById('catChart').getContext('2d');
    new Chart(catCtx, {
      type: 'pie',
      data: {
        labels: <?= json_encode($cat_labels) ?>,
        datasets: [{
          data: <?= json_encode($cat_counts) ?>,
          backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#17a2b8', '#fd7e14', '#20c997'],
        }]
      },
      options: {
        responsive: false,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  });
</script>

<?php require 'footer.php'; ?>