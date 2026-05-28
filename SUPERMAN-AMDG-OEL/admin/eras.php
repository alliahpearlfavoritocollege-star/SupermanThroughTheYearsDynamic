<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Eras — Admin</title>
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

//ADD ERA
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
  $era_name = mysqli_real_escape_string($conn, $_POST['era_name']);
  if(empty($era_name)) {
    $_SESSION['status'] = "Era name is required.";
  } else {
    mysqli_query($conn, "INSERT INTO eras (era_name) VALUES ('$era_name')");
    $_SESSION['status'] = "Era added successfully!";
  }
  header('Location: eras.php');
  exit();
}

//DELETE ERA
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
  $era_id = $_POST['era_id'];
  mysqli_query($conn, "DELETE FROM eras WHERE era_id='$era_id'");
  $_SESSION['status'] = "Successfully Deleted!";
  header('Location: eras.php');
  exit();
}

$username    = $_SESSION['username'];
$eras_result = mysqli_query($conn, "SELECT * FROM eras ORDER BY era_id ASC");
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Manage Eras</h1>
      </div>

      <?php
      if(isset($_SESSION['status'])) {
        echo "<div class='alert alert-success'>".$_SESSION['status']."</div>";
        unset($_SESSION['status']);
      }
      ?>

      <!-- Add Era Form -->
      <div class="admin-form-wrap" style="margin-bottom:32px;">
        <h2 class="form-section-title">Add New Era</h2>
        <form method="POST" class="admin-form">
          <input type="hidden" name="action" value="add">
          <div class="form-group">
            <label>Era Name</label>
            <input type="text" name="era_name" placeholder="e.g. Golden Age" required>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn-submit">Add Era</button>
          </div>
        </form>
      </div>

      <!-- Eras Table -->
      <div class="admin-section">
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Era Name</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while($era = mysqli_fetch_array($eras_result)): ?>
              <tr>
                <td><?= $era['era_id'] ?></td>
                <td><?= htmlspecialchars($era['era_name']) ?></td>
                <td class="action-btns">
                  <a href="../home.php" class="btn-view" target="_blank">View</a>
                  <a href="edit_era.php?id=<?= $era['era_id'] ?>" class="btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="era_id" value="<?= $era['era_id'] ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                  </form>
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