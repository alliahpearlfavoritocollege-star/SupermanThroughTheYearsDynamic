<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Admin Dashboard — Superman Through the Years</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
session_start();
require_once "../connection/db.php";

//Redirect if not admin
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
  header('location: ../login.php');
  exit();
}

$username = $_SESSION['username'];

//Fetch counts for overview
$total_media   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM media"))['total'];
$total_users   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_actors  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM actors"))['total'];
$total_eras    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM eras"))['total'];
$total_insights= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM insights"))['total'];

//Fetch recent media
$recent_media = mysqli_query($conn, "SELECT m.*, e.era_name FROM media m
  LEFT JOIN eras e ON m.era_id = e.era_id
  ORDER BY m.media_id DESC LIMIT 5");

//Fetch recent users
$recent_users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
?>
<body>

  <div class="admin-wrapper">

    <!-- ── Sidebar ── -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- ── Main ── -->
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Dashboard Overview</h1>
        <div class="topbar-right">
          <a href="../home.php" class="btn-back-site">&#127968; View Website</a>
          <span class="admin-user">&#128100; <?= htmlspecialchars($username) ?></span>
        </div>
      </div>

      <!-- Stats -->
      <div class="stats-grid">
        <a href="media.php" class="stat-card">
          <span class="stat-icon">&#127902;</span>
          <div>
            <span class="stat-number"><?= $total_media ?></span>
            <span class="stat-label">Total Media</span>
          </div>
        </a>
        <a href="users.php" class="stat-card">
          <span class="stat-icon">&#128100;</span>
          <div>
            <span class="stat-number"><?= $total_users ?></span>
            <span class="stat-label">Total Users</span>
          </div>
        </a>
        <a href="actors.php" class="stat-card">
          <span class="stat-icon">&#127914;</span>
          <div>
            <span class="stat-number"><?= $total_actors ?></span>
            <span class="stat-label">Actors</span>
          </div>
        </a>
        <a href="eras.php" class="stat-card">
          <span class="stat-icon">&#128336;</span>
          <div>
            <span class="stat-number"><?= $total_eras ?></span>
            <span class="stat-label">Eras</span>
          </div>
        </a>
        <div class="stat-card">
          <span class="stat-icon">&#127760;</span>
          <div>
            <span class="stat-number"><?= $total_insights ?></span>
            <span class="stat-label">Insights</span>
          </div>
        </div>
      </div>

      <!-- Recent Media -->
      <div class="admin-section">
        <div class="section-header">
          <h2 class="section-title">Recent Media</h2>
          <a href="media.php" class="btn-view-all">View All</a>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Era</th>
                <th>Year</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while($media = mysqli_fetch_assoc($recent_media)): ?>
              <tr>
                <td><?= htmlspecialchars($media['title']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($media['media_type']) ?></span></td>
                <td><?= htmlspecialchars($media['era_name'] ?? '—') ?></td>
                <td><?= $media['release_year'] ?></td>
                <td class="action-btns">
                  <a href="edit_media.php?id=<?= $media['media_id'] ?>" class="btn-edit">Edit</a>
                  <a href="delete_media.php?id=<?= $media['media_id'] ?>" class="btn-delete" onclick="return confirm('Delete this media?')">Delete</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Recent Users -->
      <div class="admin-section">
        <div class="section-header">
          <h2 class="section-title">Recent Users</h2>
          <a href="users.php" class="btn-view-all">View All</a>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
              </tr>
            </thead>
            <tbody>
              <?php while($user = mysqli_fetch_assoc($recent_users)): ?>
              <tr>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><span class="badge <?= $user['role_id'] == 1 ? 'badge-admin' : '' ?>"><?= $user['role_id'] == 1 ? 'Admin' : 'User' ?></span></td>
                <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>

  <script src="../js/admin.js"></script>
</body>
</html>