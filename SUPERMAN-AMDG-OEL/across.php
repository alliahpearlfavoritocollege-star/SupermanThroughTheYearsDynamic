<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Across the Globe — Superman Through the Years</title>
    <link rel="stylesheet" href="css/across.css">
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
$success  = '';
$error    = '';

//INSERT INSIGHT
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
  $title   = $_POST['title'];
  $content = $_POST['content'];

  if(empty($title) || empty($content)) {
    $error = "Title and content are required.";
  } else {
    $title   = mysqli_real_escape_string($conn, $title);
    $content = mysqli_real_escape_string($conn, $content);
    mysqli_query($conn, "INSERT INTO insights (user_id, title, content, created_at)
    VALUES ('$user_id', '$title', '$content', NOW())");
    $success = "Your insight has been shared!";
  }
}

//DELETE INSIGHT
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
  $insight_id = $_POST['insight_id'];

  //Only allow delete if own insight or admin
  $check = mysqli_query($conn, "SELECT * FROM insights WHERE insight_id='$insight_id' AND user_id='$user_id'");
  if(mysqli_num_rows($check) > 0 || $_SESSION['role_id'] == 1) {
    mysqli_query($conn, "DELETE FROM insights WHERE insight_id='$insight_id'");
    $success = "Insight deleted.";
  } else {
    $error = "You can only delete your own insights.";
  }
}

//FETCH ALL INSIGHTS
$insights_result = mysqli_query($conn, "SELECT i.*, u.username FROM insights i
LEFT JOIN users u ON i.user_id = u.user_id
ORDER BY i.created_at DESC");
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
      <a href="across.php" class="menu-item active">&#127760; Across the Globe</a>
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

    <!-- ── Page Header ── -->
    <div class="page-header">
      <h1 class="page-title">Across the Globe</h1>
      <p class="page-subtitle">Share your insights about Superman with the world</p>
    </div>

    <!-- ── Success / Error messages ── -->
    <?php if(!empty($success)): ?>
      <div class="alert alert-success">&#10003; <?= $success ?></div>
    <?php endif; ?>
    <?php if(!empty($error)): ?>
      <div class="alert alert-error">&#9888; <?= $error ?></div>
    <?php endif; ?>

    <!-- ADD INSIGHT FORM -->
    <section class="add-insight-section">
      <button class="btn-toggle-form" id="toggleFormBtn" onclick="toggleForm()">
        &#43; Share Your Insight
      </button>

      <div class="add-insight-form" id="addInsightForm">
        <h2 class="form-title">Share an Insight</h2>
        <form name="frmInsight" action="" method="POST" class="insight-form">
          <input type="hidden" name="action" value="add">

          <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" placeholder="Give your insight a title..." autocomplete="off">
          </div>

          <div class="form-group">
            <label for="content">Your Insight</label>
            <textarea name="content" id="content" rows="5" placeholder="Write your thoughts about Superman..."></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Share Insight</button>
            <button type="button" class="btn-cancel" onclick="toggleForm()">Cancel</button>
          </div>

        </form>
      </div>
    </section>

    <!-- INSIGHTS GRID -->
    <section class="insights-section">

      <div class="section-header">
        <h2 class="section-title">Community Insights</h2>
        <span class="results-count"><?= mysqli_num_rows($insights_result) ?> insights</span>
      </div>

      <?php if(mysqli_num_rows($insights_result) == 0): ?>
        <div class="no-results">
          <p>No insights yet. Be the first to share!</p>
        </div>
      <?php else: ?>

      <div class="insights-grid">
        <?php while($insight = mysqli_fetch_assoc($insights_result)): ?>

          <div class="insight-card">
            <div class="insight-header">
              <div class="insight-user">
                <span class="user-avatar">&#128100;</span>
                <span class="user-name"><?= htmlspecialchars($insight['username']) ?></span>
              </div>
              <span class="insight-date"><?= date('M d, Y', strtotime($insight['created_at'])) ?></span>
            </div>

            <h3 class="insight-title"><?= htmlspecialchars($insight['title']) ?></h3>
            <p class="insight-content"><?= nl2br(htmlspecialchars($insight['content'])) ?></p>

            <div class="insight-actions">
              <?php
              $is_fav = false;
              $fav_check = mysqli_query($conn, "SELECT * FROM user_favorites WHERE user_id='$user_id' AND media_id='".$insight['insight_id']."'");
              if(mysqli_num_rows($fav_check) > 0) $is_fav = true;
              ?>
              <button class="btn-insight-bookmark <?= $is_fav ? 'bookmarked' : '' ?>"
                onclick="toggleInsightBookmark(this, <?= $insight['insight_id'] ?>)">
                <?= $is_fav ? '★ Bookmarked' : '☆ Bookmark' ?>
              </button>

              <?php if($insight['user_id'] == $user_id || $_SESSION['role_id'] == 1): ?>
              <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Delete this insight?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="insight_id" value="<?= $insight['insight_id'] ?>">
                <button type="submit" class="btn-delete">&#128465; Delete</button>
              </form>
              <?php endif; ?>
            </div>

          </div>

        <?php endwhile; ?>
      </div>

      <?php endif; ?>

    </section>

  </main>

  <script src="js/across.js"></script>

</body>
</html>