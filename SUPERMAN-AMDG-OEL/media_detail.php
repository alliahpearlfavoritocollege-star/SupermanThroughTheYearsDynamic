<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Media Detail — Superman Through the Years</title>
    <link rel="stylesheet" href="css/media_detail.css">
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

$id = $_GET['id'];

//Fetch media details
$query  = mysqli_query($conn, "SELECT m.*, e.era_name FROM media m
  LEFT JOIN eras e ON m.era_id = e.era_id
  WHERE m.media_id='$id'");
$media  = mysqli_fetch_array($query);

if(!$media) {
  header('location: home.php');
  exit();
}

//Fetch actors for this media
$actors_result = mysqli_query($conn, "SELECT a.* FROM actors a
  LEFT JOIN appearances ap ON a.actor_id = ap.actor_id
  WHERE ap.media_id='$id'");

//Check if bookmarked
$is_fav   = false;
$fav_check= mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='$user_id' AND media_id='$id'");
if(mysqli_num_rows($fav_check) > 0) $is_fav = true;

//Extract YouTube video ID if video type
$video_id = '';
if($media['media_type'] == 'Video' && !empty($media['image_url'])) {
  preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $media['image_url'], $matches);
  $video_id = $matches[1] ?? '';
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
      <a href="dashboard.php" class="menu-item">&#128100; My Dashboard</a>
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

  <!-- MAIN CONTENT -->
  <main class="main-content">

    <!-- Back button -->
    <a href="javascript:history.back()" class="btn-back">&#8592; Back</a>

    <div class="detail-wrap">

      <!-- Left: Image / Video -->
      <div class="detail-media">
        <?php if($media['media_type'] == 'Video' && !empty($video_id)): ?>
          <div class="video-embed-wrap">
            <iframe src="https://www.youtube.com/embed/<?= $video_id ?>"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen></iframe>
          </div>
        <?php elseif(!empty($media['image_url'])): ?>
          <img src="<?= htmlspecialchars($media['image_url']) ?>" alt="<?= htmlspecialchars($media['title']) ?>" class="detail-img">
        <?php else: ?>
          <div class="detail-img-placeholder">
            <img src="images/superman-logo.png" alt="Superman">
          </div>
        <?php endif; ?>
      </div>

      <!-- ── Right: Info ── -->
      <div class="detail-info">

        <div class="detail-badges">
          <span class="badge-type"><?= htmlspecialchars($media['media_type']) ?></span>
          <?php if(!empty($media['era_name'])): ?>
            <span class="badge-era"><?= htmlspecialchars($media['era_name']) ?></span>
          <?php endif; ?>
        </div>

        <h1 class="detail-title"><?= htmlspecialchars($media['title']) ?></h1>

        <div class="detail-meta">
          <div class="meta-item">
            <span class="meta-label">Release Year</span>
            <span class="meta-value"><?= htmlspecialchars($media['release_year']) ?></span>
          </div>
          <?php if(!empty($media['era_name'])): ?>
          <div class="meta-item">
            <span class="meta-label">Era</span>
            <span class="meta-value"><?= htmlspecialchars($media['era_name']) ?></span>
          </div>
          <?php endif; ?>
          <div class="meta-item">
            <span class="meta-label">Type</span>
            <span class="meta-value"><?= htmlspecialchars($media['media_type']) ?></span>
          </div>
        </div>

        <!-- Actors -->
        <?php if(mysqli_num_rows($actors_result) > 0): ?>
        <div class="detail-actors">
          <h3 class="detail-section-label">&#127914; Superman Portrayed By</h3>
          <div class="actors-list">
            <?php while($actor = mysqli_fetch_array($actors_result)): ?>
            <div class="actor-card">
              <span class="actor-icon">&#128100;</span>
              <div>
                <span class="actor-name"><?= htmlspecialchars($actor['actor_name']) ?></span>
                <?php if(!empty($actor['active_years'])): ?>
                  <span class="actor-years"><?= htmlspecialchars($actor['active_years']) ?></span>
                <?php endif; ?>
              </div>
            </div>
            <?php endwhile; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Description -->
        <?php if(!empty($media['description'])): ?>
        <div class="detail-description">
          <h3 class="detail-section-label">About</h3>
          <p><?= nl2br(htmlspecialchars($media['description'])) ?></p>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="detail-actions">
          <button class="btn-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
            id="bookmarkBtn"
            onclick="toggleBookmark(this, <?= $id ?>)">
            <?= $is_fav ? '★ Bookmarked' : '☆ Bookmark' ?>
          </button>
          <a href="home.php" class="btn-back-home">&#127968; Back to Home</a>
        </div>

      </div>
    </div>

  </main>

  <script src="js/media_detail.js"></script>

</body>
</html>