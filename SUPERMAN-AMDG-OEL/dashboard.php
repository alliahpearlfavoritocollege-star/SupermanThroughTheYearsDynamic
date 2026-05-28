<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>My Dashboard — Superman Through the Years</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
session_start();
require_once "connection/db.php";

//Redirect to login if not logged in
if(!isset($_SESSION['user_id'])) {
  header('location: login.php');
  exit();
}

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

//Fetch user info
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'");
$user        = mysqli_fetch_assoc($user_result);

//Fetch bookmarked media
$bookmarks_result = mysqli_query($conn, "SELECT m.*, e.era_name FROM user_favorites uf
  LEFT JOIN media m ON uf.media_id = m.media_id
  LEFT JOIN eras e ON m.era_id = e.era_id
  WHERE uf.user_id = '$user_id'
  ORDER BY uf.favorite_id DESC");

//Fetch recent searches
$searches_result = mysqli_query($conn, "SELECT * FROM search_logs
  WHERE user_id = '$user_id'
  ORDER BY searched_at DESC LIMIT 10");

//Fetch user's insights
$insights_result = mysqli_query($conn, "SELECT * FROM insights
  WHERE user_id = '$user_id'
  ORDER BY created_at DESC");

//Count stats
$total_bookmarks = mysqli_num_rows($bookmarks_result);
$total_insights  = mysqli_num_rows($insights_result);
$total_searches  = mysqli_num_rows($searches_result);

//Handle delete insight from dashboard
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete_insight') {
  $insight_id = $_POST['insight_id'];
  $check = mysqli_query($conn, "SELECT * FROM insights WHERE insight_id='$insight_id' AND user_id='$user_id'");
  if(mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM insights WHERE insight_id='$insight_id'");
    header('location: dashboard.php');
    exit();
  }
}

//Handle remove bookmark from dashboard
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'remove_bookmark') {
  $media_id = $_POST['media_id'];
  mysqli_query($conn, "DELETE FROM user_favorites WHERE user_id='$user_id' AND media_id='$media_id'");
  header('location: dashboard.php');
  exit();
}
?>
<body>

  <!-- Page transition overlay -->
  <div class="transition-overlay" id="overlay"></div>

  <!-- HAMBURGER NAVIGATION -->
  <div class="hamburger-btn" id="hamburgerBtn" onclick="toggleMenu()">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <div class="side-menu" id="sideMenu">
    <div class="side-menu-header">
      <img src="images/superman-logo.png" alt="Logo" class="menu-logo">
      <span class="menu-title">Superman</span>
    </div>
    <nav class="menu-nav">
      <a href="home.php" class="menu-item">&#127968; Home</a>
      <a href="memorabilia.php" class="menu-item">&#127942; Memorabilia</a>
      <a href="across.php" class="menu-item">&#127760; Across the Globe</a>
      <a href="watch.php" class="menu-item">&#127902; Watch</a>
      <a href="dashboard.php" class="menu-item active">&#128100; My Dashboard</a>
    </nav>
    <div class="menu-footer">
      <?php if($_SESSION['role_id'] == 1): ?>
      <a href="admin/dashboard.php" class="sidebar-item sidebar-admin-link">&#9881; Admin Panel</a>
      <?php endif; ?>
      <span class="menu-user">&#128100; <?= htmlspecialchars($username) ?></span>
      <a href="logout.php" class="menu-logout">Log Out</a>
    </div>
  </div>

  <div class="menu-backdrop" id="menuBackdrop" onclick="toggleMenu()"></div>

  <!-- ═══════════════════════════════════════
       MAIN CONTENT
  ════════════════════════════════════════ -->
  <main class="main-content">

    <!-- ── Welcome Header ── -->
    <div class="dash-header">
      <div class="dash-welcome">
        <?php if(!empty($user['profile_pic'])): ?>
          <img src="/SUPERMAN-AMDG-OEL/uploads/profile_pics/<?= htmlspecialchars($user['profile_pic']) ?>?v=<?= time() ?>" class="dash-avatar-img" alt="Profile" onerror="this.style.display='none';">
        <?php else: ?>
          <span class="dash-avatar">&#128100;</span>
        <?php endif; ?>
        <div>
          <h1 class="dash-title">Welcome, <?= htmlspecialchars($username) ?>!</h1>
          <p class="dash-subtitle">Member since <?= date('F Y', strtotime($user['created_at'])) ?></p>
        </div>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="edit_profile.php" class="btn-edit-profile">&#9998; Edit Profile</a>
        <a href="logout.php" class="btn-logout">&#10148; Log Out</a>
      </div>
    </div>

    <!-- ── Stats Row ── -->
    <div class="stats-row">
      <div class="stat-card">
        <span class="stat-icon">★</span>
        <div>
          <span class="stat-number"><?= $total_bookmarks ?></span>
          <span class="stat-label">Bookmarks</span>
        </div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">&#127760;</span>
        <div>
          <span class="stat-number"><?= $total_insights ?></span>
          <span class="stat-label">Insights</span>
        </div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">&#128269;</span>
        <div>
          <span class="stat-number"><?= $total_searches ?></span>
          <span class="stat-label">Recent Searches</span>
        </div>
      </div>
    </div>

    <!-- BOOKMARKS SECTION -->
    <section class="dash-section">
      <div class="section-header">
        <h2 class="section-title">★ My Bookmarks</h2>
        <span class="results-count"><?= $total_bookmarks ?> saved</span>
      </div>

      <?php if($total_bookmarks == 0): ?>
        <div class="empty-state">
          <p>No bookmarks yet. Start exploring and save your favorites!</p>
          <a href="home.php" class="btn-explore">Explore Now</a>
        </div>
      <?php else: ?>
        <div class="bookmarks-grid">
          <?php
          mysqli_data_seek($bookmarks_result, 0);
          while($bm = mysqli_fetch_assoc($bookmarks_result)):
          ?>
          <div class="bookmark-card">
            <div class="bookmark-img">
              <?php if(!empty($bm['image_url'])): ?>
                <img src="<?= htmlspecialchars($bm['image_url']) ?>" alt="<?= htmlspecialchars($bm['title']) ?>">
              <?php else: ?>
                <div class="bookmark-img-placeholder">
                  <img src="images/superman-logo.png" alt="Superman">
                </div>
              <?php endif; ?>
              <span class="bookmark-type"><?= htmlspecialchars($bm['media_type'] ?? '') ?></span>
            </div>
            <div class="bookmark-body">
              <span class="bookmark-era"><?= htmlspecialchars($bm['era_name'] ?? '') ?></span>
              <h3 class="bookmark-title"><?= htmlspecialchars($bm['title'] ?? 'Unknown') ?></h3>
              <span class="bookmark-year"><?= htmlspecialchars($bm['release_year'] ?? '') ?></span>
              <div class="bookmark-actions">
                <a href="media_detail.php?id=<?= $bm['media_id'] ?>" class="btn-view-sm">View</a>
                <form method="POST" action="" style="display:inline;">
                  <input type="hidden" name="action" value="remove_bookmark">
                  <input type="hidden" name="media_id" value="<?= $bm['media_id'] ?>">
                  <button type="submit" class="btn-remove">&#10005; Remove</button>
                </form>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- MY INSIGHTS SECTION -->
    <section class="dash-section">
      <div class="section-header">
        <h2 class="section-title">&#127760; My Insights</h2>
        <span class="results-count"><?= $total_insights ?> posted</span>
      </div>

      <?php if($total_insights == 0): ?>
        <div class="empty-state">
          <p>You haven't shared any insights yet.</p>
          <a href="across.php" class="btn-explore">Share an Insight</a>
        </div>
      <?php else: ?>
        <div class="insights-list">
          <?php
          mysqli_data_seek($insights_result, 0);
          while($insight = mysqli_fetch_assoc($insights_result)):
          ?>
          <div class="insight-item">
            <div class="insight-item-header">
              <h3 class="insight-item-title"><?= htmlspecialchars($insight['title']) ?></h3>
              <span class="insight-item-date"><?= date('M d, Y', strtotime($insight['created_at'])) ?></span>
            </div>
            <p class="insight-item-content"><?= htmlspecialchars(substr($insight['content'], 0, 150)) ?>...</p>
            <div class="insight-item-actions">
              <a href="across.php" class="btn-view-sm">View on Page</a>
              <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Delete this insight?')">
                <input type="hidden" name="action" value="delete_insight">
                <input type="hidden" name="insight_id" value="<?= $insight['insight_id'] ?>">
                <button type="submit" class="btn-remove">&#128465; Delete</button>
              </form>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- RECENT SEARCHES SECTION -->
    <section class="dash-section">
      <div class="section-header">
        <h2 class="section-title">&#128269; Recent Searches</h2>
        <span class="results-count">Last 10</span>
      </div>

      <?php if($total_searches == 0): ?>
        <div class="empty-state">
          <p>No recent searches yet.</p>
          <a href="home.php" class="btn-explore">Search Now</a>
        </div>
      <?php else: ?>
        <div class="searches-list">
          <?php
          mysqli_data_seek($searches_result, 0);
          while($search = mysqli_fetch_assoc($searches_result)):
          ?>
          <a href="home.php?search=<?= urlencode($search['query_text']) ?>" class="search-item">
            <span class="search-icon">&#128269;</span>
            <span class="search-query"><?= htmlspecialchars($search['query_text']) ?></span>
            <span class="search-date"><?= date('M d, Y · h:i A', strtotime($search['searched_at'])) ?></span>
          </a>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </section>

  </main>

  <script src="js/dashboard.js"></script>

</body>
</html>