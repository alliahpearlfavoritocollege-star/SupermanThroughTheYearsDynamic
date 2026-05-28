<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Media — Admin</title>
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
$id       = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM media WHERE media_id='$id'");
$media = mysqli_fetch_array($query);

if(!$media) {
  header('location: media.php');
  exit();
}

//Get current actor for this media
$current_actor_query = mysqli_query($conn, "SELECT actor_id FROM appearances WHERE media_id='$id' LIMIT 1");
$current_actor       = mysqli_fetch_array($current_actor_query);
$current_actor_id    = $current_actor ? $current_actor['actor_id'] : '';

//UPDATE MEDIA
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
    header("Location: edit_media.php?id=$id");
    exit();
  }

  mysqli_query($conn, "UPDATE media SET title='$title', media_type='$media_type',
    release_year='$release_year', era_id='$era_id', description='$description',
    image_url='$image_url' WHERE media_id='$id'");

  //Update actor — delete old then insert new
  mysqli_query($conn, "DELETE FROM appearances WHERE media_id='$id'");
  if(!empty($actor_id)) {
    mysqli_query($conn, "INSERT INTO appearances (media_id, actor_id) VALUES ('$id', '$actor_id')");
  }

  $_SESSION['status'] = "Media updated successfully!";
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
        <h1 class="admin-page-title">Edit Media</h1>
        <a href="media.php" class="btn-back">&#8592; Back</a>
      </div>

      <?php
      if(isset($_SESSION['status'])) {
        echo "<div class='alert alert-success'>".$_SESSION['status']."</div>";
        unset($_SESSION['status']);
      }
      ?>

      <div class="admin-form-wrap">
        <form method="POST" class="admin-form">

          <div class="form-group">
            <label>Title <span style="color:#ff6b6b">*</span></label>
            <input type="text" name="title" value="<?= htmlspecialchars($media['title']) ?>" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Media Type <span style="color:#ff6b6b">*</span></label>
              <select name="media_type" required>
                <option value="" disabled>--- SELECT TYPE ---</option>
                <?php foreach(['Comic','Movie','TV Show','Animated Series'] as $type): ?>
                  <option value="<?= $type ?>" <?php if($media['media_type'] == $type) echo 'selected'; ?>><?= $type ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Release Year <span style="color:#ff6b6b">*</span></label>
              <input type="number" name="release_year" value="<?= $media['release_year'] ?>" min="1938" max="2099" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Era</label>
              <select name="era_id">
                <option value="" disabled>--- SELECT ERA ---</option>
                <?php while($era = mysqli_fetch_array($eras_result)): ?>
                  <option value="<?= $era['era_id'] ?>" <?php if($media['era_id'] == $era['era_id']) echo 'selected'; ?>><?= $era['era_name'] ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Superman Portrayed By</label>
              <select name="actor_id">
                <option value="">--- SELECT ACTOR ---</option>
                <?php while($actor = mysqli_fetch_array($actors_result)): ?>
                  <option value="<?= $actor['actor_id'] ?>" <?php if($current_actor_id == $actor['actor_id']) echo 'selected'; ?>>
                    <?= htmlspecialchars($actor['actor_name']) ?> (<?= htmlspecialchars($actor['active_years'] ?? '') ?>)
                  </option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>Image URL / YouTube URL</label>
            <input type="text" name="image_url" value="<?= htmlspecialchars($media['image_url'] ?? '') ?>" placeholder="https://...">
            <span class="form-hint">For Videos: paste the full YouTube URL here</span>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5"><?= htmlspecialchars($media['description'] ?? '') ?></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Update Media</button>
            <a href="media.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>