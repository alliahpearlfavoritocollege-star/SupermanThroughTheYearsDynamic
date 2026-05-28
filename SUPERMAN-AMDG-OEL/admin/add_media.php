<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Media — Admin</title>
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

//INSERT MEDIA
if($_SERVER["REQUEST_METHOD"] == "POST") {

  $title        = mysqli_real_escape_string($conn, $_POST['title']);
  $media_type   = mysqli_real_escape_string($conn, $_POST['media_type']);
  $release_year = mysqli_real_escape_string($conn, $_POST['release_year']);
  $era_id       = mysqli_real_escape_string($conn, $_POST['era_id']);
  $description  = mysqli_real_escape_string($conn, $_POST['description']);
  $image_url    = mysqli_real_escape_string($conn, $_POST['image_url']);
  $actor_id     = $_POST['actor_id'];

  if($title === '' || $media_type === '' || $release_year === '') {
    $_SESSION['status'] = "Please fill in the required fields.";
    header('Location: add_media.php');
    exit();
  }

  mysqli_query($conn, "INSERT INTO media (era_id, title, media_type, release_year, description, image_url)
  VALUES ('$era_id', '$title', '$media_type', '$release_year', '$description', '$image_url')");

  $media_id = mysqli_insert_id($conn);

  //Link actor if selected
  if(!empty($actor_id)) {
    mysqli_query($conn, "INSERT INTO appearances (media_id, actor_id) VALUES ('$media_id', '$actor_id')");
  }

  $_SESSION['status'] = "Media added successfully!";
  header('Location: media.php');
  exit();
}

$eras_result   = mysqli_query($conn, "SELECT * FROM eras ORDER BY era_id ASC");
$actors_result = mysqli_query($conn, "SELECT * FROM actors ORDER BY actor_name ASC");
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Add New Media</h1>
        <a href="media.php" class="btn-back">&#8592; Back</a>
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
            <input type="text" name="title" placeholder="Enter media title" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Media Type <span style="color:#ff6b6b">*</span></label>
              <select name="media_type" required>
                <option value="" disabled selected>--- SELECT TYPE ---</option>
                <option value="Comic">Comic</option>
                <option value="Movie">Movie</option>
                <option value="TV Show">TV Show</option>
                <option value="Animated Series">Animated Series</option>
              </select>
            </div>
            <div class="form-group">
              <label>Release Year <span style="color:#ff6b6b">*</span></label>
              <input type="number" name="release_year" placeholder="e.g. 1978" min="1938" max="2099" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Era</label>
              <select name="era_id">
                <option value="" disabled selected>--- SELECT ERA ---</option>
                <?php while($era = mysqli_fetch_array($eras_result)): ?>
                  <option value="<?= $era['era_id'] ?>"><?= $era['era_name'] ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Superman Portrayed By</label>
              <select name="actor_id">
                <option value="">--- SELECT ACTOR ---</option>
                <?php while($actor = mysqli_fetch_array($actors_result)): ?>
                  <option value="<?= $actor['actor_id'] ?>"><?= htmlspecialchars($actor['actor_name']) ?> (<?= htmlspecialchars($actor['active_years'] ?? '') ?>)</option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>Image URL / YouTube URL</label>
            <input type="text" name="image_url" placeholder="https://...">
            <span class="form-hint">For Videos: paste the full YouTube URL here</span>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" placeholder="Enter description..."></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Add Media</button>
            <a href="media.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>