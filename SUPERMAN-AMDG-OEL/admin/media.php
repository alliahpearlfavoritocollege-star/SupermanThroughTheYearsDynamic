<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Manage Media — Admin</title>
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

  $username     = $_SESSION['username'];
  $media_result = mysqli_query($conn, "SELECT m.*, e.era_name FROM media m
    LEFT JOIN eras e ON m.era_id = e.era_id
    WHERE m.media_type != 'Video'
    ORDER BY m.media_id DESC");
?>
<body>

  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Manage Media</h1>
        <a href="add_media.php" class="btn-add">&#43; Add Media</a>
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
                <th>Type</th>
                <th>Era</th>
                <th>Year</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while($media = mysqli_fetch_array($media_result)): ?>
              <tr>
                <td><?= $media['media_id'] ?></td>
                <td><?= $media['title'] ?></td>
                <td><span class="badge"><?= $media['media_type'] ?></span></td>
                <td><?= $media['era_name'] ?? '—' ?></td>
                <td><?= $media['release_year'] ?></td>
                <td class="action-btns">
                  <a href="../media_detail.php?id=<?= $media['media_id'] ?>" class="btn-view" target="_blank">View</a>
                  <a href="edit_media.php?id=<?= $media['media_id'] ?>" class="btn-edit">Edit</a>
                  <a href="delete_media.php?id=<?= $media['media_id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>