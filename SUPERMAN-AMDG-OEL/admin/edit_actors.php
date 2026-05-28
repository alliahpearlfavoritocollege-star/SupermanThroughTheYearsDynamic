<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Actor — Admin</title>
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

$query = mysqli_query($conn, "SELECT * FROM actors WHERE actor_id='$id'");
$actor = mysqli_fetch_array($query);

if(!$actor) {
  header('location: actors.php');
  exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $actor_name   = mysqli_real_escape_string($conn, $_POST['actor_name']);
  $active_years = mysqli_real_escape_string($conn, $_POST['active_years']);

  if(empty($actor_name)) {
    $_SESSION['status'] = "Actor name is required.";
    header("Location: edit_actor.php?id=$id");
    exit();
  }

  mysqli_query($conn, "UPDATE actors SET actor_name='$actor_name', active_years='$active_years' WHERE actor_id='$id'");
  $_SESSION['status'] = "Actor updated successfully!";
  header('Location: actors.php');
  exit();
}
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Edit Actor</h1>
        <a href="actors.php" class="btn-back">&#8592; Back</a>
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
            <label>Actor Name <span style="color:#ff6b6b">*</span></label>
            <input type="text" name="actor_name" value="<?= htmlspecialchars($actor['actor_name']) ?>" required>
          </div>

          <div class="form-group">
            <label>Active Years</label>
            <input type="text" name="active_years" value="<?= htmlspecialchars($actor['active_years'] ?? '') ?>" placeholder="e.g. 1978–1987">
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Update Actor</button>
            <a href="actors.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>