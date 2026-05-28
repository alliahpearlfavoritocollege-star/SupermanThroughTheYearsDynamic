<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Actors — Admin</title>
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

//ADD ACTOR
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
  $actor_name  = mysqli_real_escape_string($conn, $_POST['actor_name']);
  $active_years= mysqli_real_escape_string($conn, $_POST['active_years']);
  if(empty($actor_name)) {
    $_SESSION['status'] = "Actor name is required.";
  } else {
    mysqli_query($conn, "INSERT INTO actors (actor_name, active_years) VALUES ('$actor_name', '$active_years')");
    $_SESSION['status'] = "Actor added successfully!";
  }
  header('Location: actors.php');
  exit();
}

//DELETE ACTOR
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
  $actor_id = $_POST['actor_id'];
  mysqli_query($conn, "DELETE FROM appearances WHERE actor_id='$actor_id'");
  mysqli_query($conn, "DELETE FROM actors WHERE actor_id='$actor_id'");
  $_SESSION['status'] = "Successfully Deleted!";
  header('Location: actors.php');
  exit();
}

$username      = $_SESSION['username'];
$actors_result = mysqli_query($conn, "SELECT * FROM actors ORDER BY actor_id DESC");
?>
<body>

  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Manage Actors</h1>
      </div>

      <?php
      if(isset($_SESSION['status'])) {
        echo "<div class='alert alert-success'>".$_SESSION['status']."</div>";
        unset($_SESSION['status']);
      }
      ?>

      <!-- Add Actor Form -->
      <div class="admin-form-wrap" style="margin-bottom:32px;">
        <h2 class="form-section-title">Add New Actor</h2>
        <form method="POST" class="admin-form">
          <input type="hidden" name="action" value="add">
          <div class="form-row">
            <div class="form-group">
              <label>Actor Name</label>
              <input type="text" name="actor_name" placeholder="e.g. Christopher Reeve" required>
            </div>
            <div class="form-group">
              <label>Active Years</label>
              <input type="text" name="active_years" placeholder="e.g. 1978–1987">
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn-submit">Add Actor</button>
          </div>
        </form>
      </div>

      <!-- Actors Table -->
      <div class="admin-section">
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Actor Name</th>
                <th>Active Years</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while($actor = mysqli_fetch_array($actors_result)): ?>
              <tr>
                <td><?= $actor['actor_id'] ?></td>
                <td><?= htmlspecialchars($actor['actor_name']) ?></td>
                <td><?= htmlspecialchars($actor['active_years'] ?? '—') ?></td>
                <td class="action-btns">
                  <a href="../home.php" class="btn-view" target="_blank">View</a>
                  <a href="edit_actor.php?id=<?= $actor['actor_id'] ?>" class="btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="actor_id" value="<?= $actor['actor_id'] ?>">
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