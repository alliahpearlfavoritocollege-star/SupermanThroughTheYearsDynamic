<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Video — Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
session_start();
require_once "../connection/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
  header('location: ../login.php');
  exit();
}

$username = $_SESSION['username'];

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $title        = mysqli_real_escape_string($conn, $_POST['title']);
  $release_year = $_POST['release_year'];
  $era_id       = $_POST['era_id'];
  $description  = mysqli_real_escape_string($conn, $_POST['description']);
  $image_url    = mysqli_real_escape_string($conn, $_POST['image_url']);

  if($title === '' || $release_year === '') {
    $_SESSION['status'] = "Title and release year are required.";
    header('Location: add_video.php');
    exit();
  }

  mysqli_query($conn, "INSERT INTO media (era_id, title, media_type, release_year, description, image_url)
  VALUES ('$era_id', '$title', 'Video', '$release_year', '$description', '$image_url')");

  $_SESSION['status'] = "Video added successfully!";
  header('Location: videos.php');
  exit();
}

$eras_result = mysqli_query($conn, "SELECT * FROM eras ORDER BY era_id ASC");
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Add Video</h1>
        <a href="videos.php" class="btn-back">&#8592; Back</a>
      </div>

      <?php
      if(isset($_SESSION['status'])) {
        echo "<div class='alert alert-error'>".$_SESSION['status']."</div>";
        unset($_SESSION['status']);
      }
      ?>

      <div class="admin-form-wrap">
        <form method="POST" class="admin-form">

          <div class="form-group">
            <label>Title <span style="color:#ff6b6b">*</span></label>
            <input type="text" name="title" placeholder="e.g. Superman (1978) — Official Trailer" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Release Year <span style="color:#ff6b6b">*</span></label>
              <input type="number" name="release_year" placeholder="e.g. 1978" min="1938" max="2099" required>
            </div>
            <div class="form-group">
              <label>Era</label>
              <select name="era_id">
                <option value="" disabled selected>--- SELECT ERA ---</option>
                <?php while($era = mysqli_fetch_array($eras_result)): ?>
                  <option value="<?= $era['era_id'] ?>"><?= $era['era_name'] ?></option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>YouTube URL <span style="color:#ff6b6b">*</span></label>
            <input type="text" name="image_url" placeholder="https://www.youtube.com/watch?v=xxxxx">
            <span class="form-hint">Paste the full YouTube URL — thumbnail loads automatically</span>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Enter video description..."></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Add Video</button>
            <a href="videos.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>