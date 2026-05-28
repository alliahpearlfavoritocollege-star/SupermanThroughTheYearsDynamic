<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Home — Superman Through the Years</title>
    <link rel="stylesheet" href="css/home.css">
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

//Fetch featured media (latest)
$featured = mysqli_fetch_assoc(mysqli_query($conn, "SELECT m.*, e.era_name FROM media m LEFT JOIN eras e ON m.era_id = e.era_id ORDER BY m.release_year DESC LIMIT 1"));

//Fetch all media with era
$media_result = mysqli_query($conn, "SELECT m.*, e.era_name FROM media m LEFT JOIN eras e ON m.era_id = e.era_id ORDER BY m.release_year DESC");

//Fetch eras for filter
$eras_result = mysqli_query($conn, "SELECT * FROM eras ORDER BY era_id ASC");

//Fetch media types for filter
$types_result = mysqli_query($conn, "SELECT DISTINCT media_type FROM media ORDER BY media_type ASC");

//Handle search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$era_filter = isset($_GET['era']) ? $_GET['era'] : '';
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';

$query = "SELECT m.*, e.era_name FROM media m LEFT JOIN eras e ON m.era_id = e.era_id WHERE 1=1";

if(!empty($search)) {
  $query .= " AND (m.title LIKE '%$search%' OR m.description LIKE '%$search%')";
}
if(!empty($era_filter)) {
  $query .= " AND m.era_id = '$era_filter'";
}
if(!empty($type_filter)) {
  $query .= " AND m.media_type = '$type_filter'";
}

$query .= " ORDER BY m.release_year DESC";
$media_result = mysqli_query($conn, $query);

//Log search to search_logs
if(!empty($search)) {
  mysqli_query($conn, "INSERT INTO search_logs (user_id, query_text, searched_at) VALUES ('".$_SESSION['user_id']."', '$search', NOW())");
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

  <!-- Side Menu -->
  <div class="side-menu" id="sideMenu">
    <div class="side-menu-header">
      <img src="images/superman-logo.png" alt="Logo" class="menu-logo">
      <span class="menu-title">Superman</span>
    </div>
    <nav class="menu-nav">
      <a href="home.php" class="menu-item active">&#127968; Home</a>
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

  <!-- Overlay backdrop -->
  <div class="menu-backdrop" id="menuBackdrop" onclick="toggleMenu()"></div>

  <!-- MAIN CONTENT -->
  <main class="main-content">

    <!-- Search & Filter Bar -->
    <div class="search-bar-wrap">
      <form method="GET" action="home.php" class="search-form">

        <div class="search-input-wrap">
          <span class="search-icon">&#128269;</span>
          <input type="text" name="search" placeholder="Search titles, descriptions..." value="<?= htmlspecialchars($search) ?>">
        </div>

        <select name="era">
          <option value="">All Eras</option>
          <?php
          mysqli_data_seek($eras_result, 0);
          while($era = mysqli_fetch_assoc($eras_result)): ?>
            <option value="<?= $era['era_id'] ?>" <?= ($era_filter == $era['era_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($era['era_name']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <select name="type">
          <option value="">All Types</option>
          <?php
          mysqli_data_seek($types_result, 0);
          while($type = mysqli_fetch_assoc($types_result)): ?>
            <option value="<?= $type['media_type'] ?>" <?= ($type_filter == $type['media_type']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($type['media_type']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <button type="submit" class="btn-search">Search</button>

        <?php if(!empty($search) || !empty($era_filter) || !empty($type_filter)): ?>
          <a href="home.php" class="btn-clear">Clear</a>
        <?php endif; ?>

      </form>
    </div>

    <!-- Featured Hero Section -->
    <?php if($featured && empty($search) && empty($era_filter) && empty($type_filter)): ?>
    <?php
    $featured_img = '';
    if(!empty($featured['image_url'])) {
      if($featured['media_type'] == 'Video') {
        preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $featured['image_url'], $ft_matches);
        if(!empty($ft_matches[1])) {
          $featured_img = 'https://img.youtube.com/vi/'.$ft_matches[1].'/hqdefault.jpg';
        }
      } else {
        $featured_img = $featured['image_url'];
      }
    }
    ?>
    <section class="featured-section" <?php if(!empty($featured_img)): ?>style="background: linear-gradient(to right, rgba(11,11,15,0.95) 40%, rgba(11,11,15,0.3)), url('<?= htmlspecialchars($featured_img) ?>') center/cover no-repeat;"<?php endif; ?>>
      <div class="featured-wrap">
        <div class="featured-content">
          <span class="featured-badge">Featured</span>
          <span class="featured-era"><?= htmlspecialchars($featured['era_name'] ?? '') ?></span>
          <h1 class="featured-title"><?= htmlspecialchars($featured['title']) ?></h1>
          <div class="featured-meta">
            <span class="meta-tag"><?= htmlspecialchars($featured['media_type']) ?></span>
            <span class="meta-tag"><?= htmlspecialchars($featured['release_year']) ?></span>
          </div>
          <p class="featured-desc"><?= htmlspecialchars(substr($featured['description'] ?? '', 0, 200)) ?>...</p>
          <div class="featured-actions">
            <a href="media_detail.php?id=<?= $featured['media_id'] ?>" class="btn-view">View Details</a>
            <?php
            $is_fav = false;
            $fav_check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='".$_SESSION['user_id']."' AND media_id='".$featured['media_id']."'");
            if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
            ?>
            <button class="btn-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
              onclick="toggleBookmark(this, <?= $featured['media_id'] ?>)">
              <?= $is_fav ? '★ Bookmarked' : '☆ Bookmark' ?>
            </button>
          </div>
        </div>
        <?php if(!empty($featured_img)): ?>
        <div class="featured-img-wrap">
          <img src="<?= htmlspecialchars($featured_img) ?>" alt="<?= htmlspecialchars($featured['title']) ?>">
        </div>
        <?php endif; ?>
      </div>
    </section>
    <?php endif; ?>

    <!-- Media Cards Grid -->
    <section class="cards-section">

      <div class="section-header">
        <h2 class="section-title">
          <?php if(!empty($search)): ?>
            Results for "<?= htmlspecialchars($search) ?>"
          <?php elseif(!empty($era_filter) || !empty($type_filter)): ?>
            Filtered Results
          <?php else: ?>
            The Superman Archives
          <?php endif; ?>
        </h2>
        <span class="results-count"><?= mysqli_num_rows($media_result) ?> entries</span>
      </div>

      <?php if(mysqli_num_rows($media_result) == 0): ?>
        <div class="no-results">
          <p>No results found. <a href="home.php">Clear filters</a></p>
        </div>
      <?php else: ?>

      <div class="cards-grid">
        <?php while($media = mysqli_fetch_assoc($media_result)): ?>

          <?php
          $is_fav = false;
          $fav_check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='".$_SESSION['user_id']."' AND media_id='".$media['media_id']."'");
          if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
          ?>

          <div class="media-card">
            <div class="card-img-wrap">
              <?php
              $img_src = '';
              if(!empty($media['image_url'])) {
                if($media['media_type'] == 'Video') {
                  // Extract YouTube video ID and use thumbnail
                  preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $media['image_url'], $yt_matches);
                  if(!empty($yt_matches[1])) {
                    $img_src = 'https://img.youtube.com/vi/'.$yt_matches[1].'/hqdefault.jpg';
                  }
                } else {
                  $img_src = $media['image_url'];
                }
              }
              ?>
              <?php if(!empty($img_src)): ?>
                <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($media['title']) ?>">
              <?php else: ?>
                <div class="card-img-placeholder">
                  <img src="images/superman-logo.png" alt="Superman">
                </div>
              <?php endif; ?>
              <span class="card-type-badge"><?= htmlspecialchars($media['media_type']) ?></span>
            </div>
            <div class="card-body">
              <span class="card-era"><?= htmlspecialchars($media['era_name'] ?? '') ?></span>
              <h3 class="card-title"><?= htmlspecialchars($media['title']) ?></h3>
              <span class="card-year"><?= htmlspecialchars($media['release_year']) ?></span>
              <p class="card-desc"><?= htmlspecialchars(substr($media['description'] ?? '', 0, 100)) ?>...</p>
              <div class="card-actions">
                <a href="media_detail.php?id=<?= $media['media_id'] ?>" class="btn-card-view">View</a>
                <button class="btn-card-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
                  onclick="toggleBookmark(this, <?= $media['media_id'] ?>)">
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

  <script src="js/home.js"></script>

</body>
</html>