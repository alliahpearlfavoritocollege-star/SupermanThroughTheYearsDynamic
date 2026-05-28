<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Memorabilia — Superman Through the Years</title>
    <link rel="stylesheet" href="css/memorabilia.css">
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

//Fetch all memorabilia
$memo_result = mysqli_query($conn, "SELECT * FROM memorabilia ORDER BY memo_id DESC");

//Fetch featured (first 5 for slider)
$slider_result = mysqli_query($conn, "SELECT * FROM memorabilia ORDER BY memo_id DESC LIMIT 5");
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
      <a href="memorabilia.php" class="menu-item active">&#127942; Memorabilia</a>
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

    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">Memorabilia</h1>
      <p class="page-subtitle">A collection of Superman's legacy through the years</p>
    </div>

    <!-- FEATURED SLIDER -->
    <?php if(mysqli_num_rows($slider_result) > 0): ?>
    <section class="slider-section">
      <div class="slider-wrapper" id="sliderWrapper">
        <div class="slider-track" id="sliderTrack">

          <?php
          $slide_index = 0;
          while($slide = mysqli_fetch_assoc($slider_result)):
            $is_fav = false;
            $fav_check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='".$_SESSION['user_id']."' AND media_id='".$slide['memo_id']."'");
            if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
          ?>

          <div class="slide" data-index="<?= $slide_index ?>"
            <?php if(!empty($slide['image_url'])): ?>
            style="background: linear-gradient(to right, rgba(11,11,15,0.95) 40%, rgba(11,11,15,0.3)), url('<?= htmlspecialchars($slide['image_url']) ?>') center/cover no-repeat;"
            <?php endif; ?>>
            <div class="slide-content">
              <?php if(!empty($slide['image_url'])): ?>
              <div class="slide-img">
                <img src="<?= htmlspecialchars($slide['image_url']) ?>" alt="<?= htmlspecialchars($slide['memo_name']) ?>">
              </div>
              <?php endif; ?>
              <div class="slide-text">
                <span class="slide-badge">Featured</span>
                <h2 class="slide-title"><?= htmlspecialchars($slide['memo_name']) ?></h2>
                <p class="slide-desc"><?= htmlspecialchars(substr($slide['description'] ?? '', 0, 200)) ?>...</p>
                <button class="btn-slide-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
                  onclick="toggleMemoBookmark(this, <?= $slide['memo_id'] ?>)">
                  <?= $is_fav ? '★ Bookmarked' : '☆ Bookmark' ?>
                </button>
              </div>
            </div>
          </div>

          <?php
          $slide_index++;
          endwhile;
          ?>

        </div>
      </div>

      <!-- Slider Controls -->
      <button class="slider-btn slider-prev" onclick="prevSlide()">&#8592;</button>
      <button class="slider-btn slider-next" onclick="nextSlide()">&#8594;</button>

      <!-- Slider Dots -->
      <div class="slider-dots" id="sliderDots">
        <?php for($i = 0; $i < $slide_index; $i++): ?>
          <span class="dot <?= $i === 0 ? 'active' : '' ?>" onclick="goToSlide(<?= $i ?>)"></span>
        <?php endfor; ?>
      </div>

    </section>
    <?php endif; ?>

    <!-- MEMORABILIA GRID -->
    <section class="grid-section">

      <div class="section-header">
        <h2 class="section-title">All Memorabilia</h2>
        <span class="results-count"><?= mysqli_num_rows($memo_result) ?> items</span>
      </div>

      <?php if(mysqli_num_rows($memo_result) == 0): ?>
        <div class="no-results">
          <p>No memorabilia found yet. Check back soon!</p>
        </div>
      <?php else: ?>

      <div class="memo-grid">
        <?php
        mysqli_data_seek($memo_result, 0);
        while($memo = mysqli_fetch_assoc($memo_result)):
          $is_fav = false;
          $fav_check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='".$_SESSION['user_id']."' AND media_id='".$memo['memo_id']."'");
          if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
        ?>

        <div class="memo-card" onclick="openModal('<?= addslashes(htmlspecialchars($memo['memo_name'])) ?>', '<?= addslashes(htmlspecialchars($memo['description'] ?? '')) ?>', '<?= htmlspecialchars($memo['image_url'] ?? '') ?>')" style="cursor:pointer;">
          <div class="memo-img-wrap">
            <?php if(!empty($memo['image_url'])): ?>
              <img src="<?= htmlspecialchars($memo['image_url']) ?>" alt="<?= htmlspecialchars($memo['memo_name']) ?>" style="width:100%; height:100%; object-fit:cover;">
            <?php else: ?>
            <div class="memo-img-placeholder">
              <img src="images/superman-logo.png" alt="Superman">
            </div>
            <?php endif; ?>
          </div>
          <div class="memo-body">
            <h3 class="memo-title"><?= htmlspecialchars($memo['memo_name']) ?></h3>
            <p class="memo-desc"><?= htmlspecialchars(substr($memo['description'] ?? '', 0, 120)) ?>...</p>
            <div class="memo-actions">
              <button class="btn-memo-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
                onclick="event.stopPropagation(); toggleMemoBookmark(this, <?= $memo['memo_id'] ?>)">
                <?= $is_fav ? '★ Bookmarked' : '☆ Bookmark' ?>
              </button>
            </div>
          </div>
        </div>

        <?php endwhile; ?>
      </div>

      <?php endif; ?>

    </section>

  </main>


  <!-- MEMORABILIA MODAL -->
  <div class="memo-modal-overlay" id="memoModalOverlay" onclick="closeModal()">
    <div class="memo-modal" onclick="event.stopPropagation()">
      <button class="memo-modal-close" onclick="closeModal()">&#10005;</button>
      <div class="memo-modal-img" id="memoModalImg"></div>
      <div class="memo-modal-body">
        <span class="memo-modal-tag">Memorabilia</span>
        <h2 class="memo-modal-title" id="memoModalTitle"></h2>
        <div class="memo-modal-divider"></div>
        <p class="memo-modal-desc" id="memoModalDesc"></p>
      </div>
    </div>
  </div>

  <script src="js/memorabilia.js"></script>

</body>
</html>