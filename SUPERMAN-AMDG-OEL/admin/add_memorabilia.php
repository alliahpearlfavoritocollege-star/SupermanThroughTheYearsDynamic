<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Memorabilia — Admin</title>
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

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $memo_name   = mysqli_real_escape_string($conn, $_POST['memo_name']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $image_url   = mysqli_real_escape_string($conn, $_POST['image_url']);
  $user_id     = $_SESSION['user_id'];

  if($memo_name === '') {
    $_SESSION['status'] = "Name is required.";
    header('Location: add_memorabilia.php');
    exit();
  }

  mysqli_query($conn, "INSERT INTO memorabilia (user_id, memo_name, description, image_url)
  VALUES ('$user_id', '$memo_name', '$description', '$image_url')");

  $_SESSION['status'] = "Memorabilia added successfully!";
  header('Location: memorabilia.php');
  exit();
}
?>
<body>



  <div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <main class="admin-main">

      <div class="admin-topbar">
        <h1 class="admin-page-title">Add Memorabilia</h1>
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
            <input type="text" name="memo_name" placeholder="e.g. Green Kryptonite — Superman (1978)" required>
          </div>

          <div class="form-group">
            <label>Image URL</label>
            <input type="text" name="image_url" placeholder="https://...">
            <span class="form-hint">Paste a direct image link for this memorabilia item</span>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="6" placeholder="Describe the memorabilia item..."></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Add Memorabilia</button>
            <a href="memorabilia.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

      <!-- Kryptonite Types Reference -->
      <div class="admin-section" style="margin-top:32px;">
        <h2 class="section-title" style="margin-bottom:16px;">&#128204; Kryptonite Types Reference</h2>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr><th>Type</th><th>Color</th><th>Effect on Superman</th></tr>
            </thead>
            <tbody>
              <tr><td>Green Kryptonite</td><td>Green</td><td>Weakens and can kill Superman</td></tr>
              <tr><td>Red Kryptonite</td><td>Red</td><td>Unpredictable effects — personality changes</td></tr>
              <tr><td>Gold Kryptonite</td><td>Gold</td><td>Permanently removes Superman's powers</td></tr>
              <tr><td>Black Kryptonite</td><td>Black</td><td>Splits Superman into two beings</td></tr>
              <tr><td>Blue Kryptonite</td><td>Blue</td><td>Affects Bizarro, heals Superman</td></tr>
              <tr><td>White Kryptonite</td><td>White</td><td>Kills all plant life</td></tr>
              <tr><td>Silver Kryptonite</td><td>Silver</td><td>Causes extreme paranoia and hallucinations</td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
  <script src="../js/admin.js"></script>
</body>
</html>