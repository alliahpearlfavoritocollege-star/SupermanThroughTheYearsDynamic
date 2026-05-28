<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Kryptonite — Admin</title>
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
  $memo_id = $_POST['memo_id'];
  mysqli_query($conn, "DELETE FROM memorabilia WHERE memo_id='$memo_id'");
  $_SESSION['status'] = "Successfully Deleted!";
  header('Location: memorabilia.php');
  exit();
}

$username    = $_SESSION['username'];
$memo_result = mysqli_query($conn, "SELECT * FROM memorabilia ORDER BY memo_id DESC");
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Manage Kryptonite Entries</h1>
        <a href="add_memorabilia.php" class="btn-add">&#43; Add Kryptonite</a>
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
                <th>Kryptonite / Appearance</th>
                <th>Description</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if(mysqli_num_rows($memo_result) == 0): ?>
              <tr>
                <td colspan="4" style="text-align:center; color:rgba(255,255,255,0.3); padding:32px;">No kryptonite entries yet. Add one!</td>
              </tr>
              <?php else: ?>
              <?php while($memo = mysqli_fetch_array($memo_result)): ?>
              <tr>
                <td><?= $memo['memo_id'] ?></td>
                <td><?= htmlspecialchars($memo['memo_name']) ?></td>
                <td style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars(substr($memo['description'] ?? '', 0, 80)) ?>...</td>
                <td class="action-btns">
                  <a href="../memorabilia.php" class="btn-view" target="_blank">View</a>
                  <a href="edit_memorabilia.php?id=<?= $memo['memo_id'] ?>" class="btn-edit">Edit</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="memo_id" value="<?= $memo['memo_id'] ?>">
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