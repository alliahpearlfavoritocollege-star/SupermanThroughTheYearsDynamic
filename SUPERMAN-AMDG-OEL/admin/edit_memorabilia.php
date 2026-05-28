<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Memorabilia — Admin</title>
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

$query = mysqli_query($conn, "SELECT * FROM memorabilia WHERE memo_id='$id'");
$memo  = mysqli_fetch_array($query);

if(!$memo) {
  header('location: memorabilia.php');
  exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $memo_name   = mysqli_real_escape_string($conn, $_POST['memo_name']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $image_url   = mysqli_real_escape_string($conn, $_POST['image_url']);

  if($memo_name === '') {
    $_SESSION['status'] = "Name is required.";
    header("Location: edit_memorabilia.php?id=$id");
    exit();
  }

  mysqli_query($conn, "UPDATE memorabilia SET memo_name='$memo_name', description='$description', image_url='$image_url' WHERE memo_id='$id'");
  $_SESSION['status'] = "Memorabilia updated successfully!";
  header('Location: memorabilia.php');
  exit();
}
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Edit Memorabilia</h1>
        <a href="memorabilia.php" class="btn-back">&#8592; Back</a>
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
            <label>Name <span style="color:#ff6b6b">*</span></label>
            <input type="text" name="memo_name" value="<?= htmlspecialchars($memo['memo_name']) ?>" required>
          </div>

          <div class="form-group">
            <label>Image URL</label>
            <input type="text" name="image_url" value="<?= htmlspecialchars($memo['image_url'] ?? '') ?>" placeholder="https://...">
            <span class="form-hint">Paste a direct image link for this memorabilia item</span>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="6"><?= htmlspecialchars($memo['description'] ?? '') ?></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Update Memorabilia</button>
            <a href="memorabilia.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>