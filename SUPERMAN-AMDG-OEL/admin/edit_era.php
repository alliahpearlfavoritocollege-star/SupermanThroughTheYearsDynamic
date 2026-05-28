<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Era — Admin</title>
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

$query = mysqli_query($conn, "SELECT * FROM eras WHERE era_id='$id'");
$era   = mysqli_fetch_array($query);

if(!$era) {
  header('location: eras.php');
  exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $era_name = mysqli_real_escape_string($conn, $_POST['era_name']);

  if(empty($era_name)) {
    $_SESSION['status'] = "Era name is required.";
    header("Location: edit_era.php?id=$id");
    exit();
  }

  mysqli_query($conn, "UPDATE eras SET era_name='$era_name' WHERE era_id='$id'");
  $_SESSION['status'] = "Era updated successfully!";
  header('Location: eras.php');
  exit();
}
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Edit Era</h1>
        <a href="eras.php" class="btn-back">&#8592; Back</a>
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
            <label>Era Name <span style="color:#ff6b6b">*</span></label>
            <input type="text" name="era_name" value="<?= htmlspecialchars($era['era_name']) ?>" required>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Update Era</button>
            <a href="eras.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>