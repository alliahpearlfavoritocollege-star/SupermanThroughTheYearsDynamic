<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Videos — Admin</title>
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

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
  $media_id = $_POST['media_id'];
  mysqli_query($conn, "DELETE FROM appearances WHERE media_id='$media_id'");
  mysqli_query($conn, "DELETE FROM user_favorites WHERE media_id='$media_id'");
  mysqli_query($conn, "DELETE FROM media WHERE media_id='$media_id'");
  $_SESSION['status'] = "Successfully Deleted!";
  header('Location: videos.php');
  exit();
}

$username      = $_SESSION['username'];
$videos_result = mysqli_query($conn, "SELECT m.*, e.era_name FROM media m
  LEFT JOIN eras e ON m.era_id = e.era_id
  WHERE m.media_type = 'Video'
  ORDER BY m.media_id DESC");
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Manage Videos</h1>
        <a href="add_video.php" class="btn-add">&#43; Add Video</a>
      </div>

      <?php
      if(isset($_SESSION['status'])) {
        echo "<div class='alert alert-success'>".$_SESSION['status']."</div>";
        unset($_SESSION['status']);
      }
      ?>

      <div class="admin-section">
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Era</th>
                <th>Year</th>
                <th>YouTube URL</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if(mysqli_num_rows($videos_result) == 0): ?>
              <tr>
                <td colspan="6" style="text-align:center; color:rgba(255,255,255,0.3); padding:32px;">No videos found. Add one!</td>
              </tr>
              <?php else: ?>
              <?php while($video = mysqli_fetch_array($videos_result)): ?>
              <tr>
                <td><?= $video['media_id'] ?></td>
                <td><?= htmlspecialchars($video['title']) ?></td>
                <td><?= htmlspecialchars($video['era_name'] ?? '—') ?></td>
                <td><?= $video['release_year'] ?></td>
                <td>
                  <?php if(!empty($video['image_url'])): ?>
                    <a href="<?= htmlspecialchars($video['image_url']) ?>" target="_blank" style="color:#6ab3f5; font-size:12px;">&#9654; View</a>
                  <?php else: ?>
                    <span style="color:rgba(255,255,255,0.3);">—</span>
                  <?php endif; ?>
                </td>
                <td class="action-btns">
                  <a href="../watch.php" class="btn-view" target="_blank">View</a>
                  <a href="edit_video.php?id=<?= $video['media_id'] ?>" class="btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="media_id" value="<?= $video['media_id'] ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                  </form>
                </td>
              </tr>
              <?php endwhile; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>