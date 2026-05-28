<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Watch — Superman Through the Years</title>
    <link rel="stylesheet" href="css/watch.css">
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

$username = $_SESSION['username'];
$user_id  = $_SESSION['user_id'];

//Fetch all media where media_type = 'video' and has a youtube link
//Storing youtube links in the description field as a URL
//Fetch videos from media table where media_type = 'Video'
$videos_result = mysqli_query($conn, "SELECT m.*, e.era_name,
  GROUP_CONCAT(a.actor_name SEPARATOR ', ') AS actors
  FROM media m
  LEFT JOIN eras e ON m.era_id = e.era_id
  LEFT JOIN appearances ap ON m.media_id = ap.media_id
  LEFT JOIN actors a ON ap.actor_id = a.actor_id
  WHERE m.media_type = 'Video'
  GROUP BY m.media_id
  ORDER BY m.release_year DESC");

//Fetch eras for filter
$eras_result = mysqli_query($conn, "SELECT * FROM eras ORDER BY era_id ASC");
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
      <a href="watch.php" class="menu-item active">&#127902; Watch</a>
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

    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">Watch</h1>
      <p class="page-subtitle">Superman videos, clips, and trailers through the years</p>
    </div>

    <!-- Era Filter -->
    <div class="filter-bar">
      <form method="GET" action="watch.php" class="filter-form">
        <select name="era" onchange="this.form.submit()">
          <option value="">All Eras</option>
          <?php while($era = mysqli_fetch_assoc($eras_result)): ?>
            <option value="<?= $era['era_id'] ?>"
              <?= (isset($_GET['era']) && $_GET['era'] == $era['era_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($era['era_name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
        <?php if(isset($_GET['era']) && !empty($_GET['era'])): ?>
          <a href="watch.php" class="btn-clear">Clear</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- Video Modal -->
    <div class="video-modal" id="videoModal">
      <div class="modal-backdrop" onclick="closeModal()"></div>
      <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">&#10005;</button>
        <div class="modal-video-wrap">
          <iframe id="modalIframe" src="" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen></iframe>
        </div>
        <div class="modal-info">
          <h3 id="modalTitle"></h3>
          <p id="modalMeta"></p>
        </div>
      </div>
    </div>

    <!-- Videos Grid -->
    <section class="videos-section">

      <div class="section-header">
        <h2 class="section-title">All Videos</h2>
        <span class="results-count"><?= mysqli_num_rows($videos_result) ?> videos</span>
      </div>

      <?php if(mysqli_num_rows($videos_result) == 0): ?>
        <div class="no-results">
          <p>No videos found yet. Check back soon!</p>
        </div>
      <?php else: ?>

      <div class="videos-grid">
        <?php while($video = mysqli_fetch_assoc($videos_result)):

          //Extract YouTube video ID from image_url field
          $youtube_url = $video['image_url'] ?? '';
          $video_id = '';
          if(!empty($youtube_url)) {
            preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $youtube_url, $matches);
            $video_id = $matches[1] ?? '';
          }
          $thumbnail = $video_id ? "https://img.youtube.com/vi/{$video_id}/hqdefault.jpg" : '';

          $is_fav = false;
          $fav_check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='$user_id' AND media_id='".$video['media_id']."'");
          if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
        ?>

        <div class="video-card">
          <div class="video-thumb-wrap" onclick="openModal('<?= $video_id ?>', '<?= htmlspecialchars($video['title'], ENT_QUOTES) ?>', '<?= htmlspecialchars($video['era_name'] ?? '', ENT_QUOTES) ?> · <?= $video['release_year'] ?>')">
            <?php if($thumbnail): ?>
              <img src="<?= $thumbnail ?>" alt="<?= htmlspecialchars($video['title']) ?>" class="video-thumb">
            <?php else: ?>
              <div class="video-thumb-placeholder">
                <img src="images/superman-logo.png" alt="Superman">
              </div>
            <?php endif; ?>
            <div class="play-overlay">
              <div class="play-btn">&#9654;</div>
            </div>
          </div>

          <div class="video-body">
            <div class="video-meta-top">
              <span class="video-era"><?= htmlspecialchars($video['era_name'] ?? '') ?></span>
              <span class="video-year"><?= $video['release_year'] ?></span>
            </div>
            <h3 class="video-title"><?= htmlspecialchars($video['title']) ?></h3>
            <?php if(!empty($video['actors'])): ?>
              <p class="video-actors">&#127914; <?= htmlspecialchars($video['actors']) ?></p>
            <?php endif; ?>
            <p class="video-desc"><?= htmlspecialchars(substr($video['description'] ?? '', 0, 90)) ?>...</p>

            <div class="video-actions">
              <button class="btn-watch" onclick="openModal('<?= $video_id ?>', '<?= htmlspecialchars($video['title'], ENT_QUOTES) ?>', '<?= htmlspecialchars($video['era_name'] ?? '', ENT_QUOTES) ?> · <?= $video['release_year'] ?>')">
                &#9654; Watch
              </button>
              <button class="btn-video-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
                onclick="toggleVideoBookmark(this, <?= $video['media_id'] ?>)">
                <?= $is_fav ? '★' : '☆' ?>
              </button>
            </div>
          </div>
        </div>

        <?php endwhile; ?>
      </div>

      <?php endif; ?>

    </section>

  </main>

  <script src="js/watch.js"></script>

</body>
</html>