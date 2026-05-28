<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Manage Users — Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
session_start();

  //DELETE USER
  if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $del_user_id = $_POST['del_user_id'];
    include "../connection/db.php";

    if($del_user_id == $_SESSION['user_id']) {
      $_SESSION['status'] = "You cannot delete your own account.";
    } else {
      mysqli_query($conn, "DELETE FROM user_favorites WHERE user_id='$del_user_id'");
      mysqli_query($conn, "DELETE FROM search_logs WHERE user_id='$del_user_id'");
      mysqli_query($conn, "DELETE FROM insights WHERE user_id='$del_user_id'");
      mysqli_query($conn, "DELETE FROM users WHERE user_id='$del_user_id'");
      $_SESSION['status'] = "Successfully Deleted!";
    }
    header('Location: users.php');
    exit();
  }

  //CHANGE ROLE
  if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'change_role') {
    $role_user_id = $_POST['role_user_id'];
    $new_role     = $_POST['new_role'];
    include "../connection/db.php";
    mysqli_query($conn, "UPDATE users SET role_id='$new_role' WHERE user_id='$role_user_id'");
    $_SESSION['status'] = "User role updated successfully!";
    header('Location: users.php');
    exit();
  }
?>
<body>

  <?php
  require_once "../connection/db.php";
  if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header('location: ../login.php');
    exit();
  }
  $username     = $_SESSION['username'];
  $users_result = mysqli_query($conn, "SELECT u.*, r.role_name FROM users u
    LEFT JOIN roles r ON u.role_id = r.role_id
    ORDER BY u.user_id DESC");
  ?>

  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Manage Users</h1>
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
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while($user = mysqli_fetch_array($users_result)): ?>
              <tr>
                <td><?= $user['user_id'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['email'] ?></td>
                <td>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="change_role">
                    <input type="hidden" name="role_user_id" value="<?= $user['user_id'] ?>">
                    <select name="new_role" onchange="this.form.submit()" class="role-select">
                      <option value="1" <?php if($user['role_id'] == 1) echo 'selected'; ?>>Admin</option>
                      <option value="2" <?php if($user['role_id'] == 2) echo 'selected'; ?>>User</option>
                    </select>
                  </form>
                </td>
                <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                <td class="action-btns">
                  <?php if($user['user_id'] != $_SESSION['user_id']): ?>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="del_user_id" value="<?= $user['user_id'] ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                  </form>
                  <?php else: ?>
                    <span class="btn-edit" style="opacity:0.3; cursor:default; pointer-events:none;">You</span>
                  <?php endif; ?>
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