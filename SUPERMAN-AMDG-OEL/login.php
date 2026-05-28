<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Log In — Superman Through the Years</title>
  <link rel="stylesheet" href="css/login.css">
  <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
  session_start();
  $error = '';

  // Redirect if already logged in
  if(isset($_SESSION['user_id'])) {
    header('location: home.php');
    exit();
  }

  // LOGIN
  if(isset($_POST['submit'])) {
    require_once "connection/db.php";

    $login    = mysqli_real_escape_string($conn, $_POST['login']);
    $password = $_POST['password'];

    if(empty($login) || empty($password)) {
      $error = "All fields are required.";
    } else {
      $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$login' OR email='$login'");
      $user   = mysqli_fetch_assoc($result);

      if($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id']  = $user['role_id'];

        if($user['role_id'] == 1) {
          header('location: admin/dashboard.php');
        } else {
          header('location: home.php');
        }
        exit();
      } else {
        $error = "Invalid username/email or password.";
      }
    }
    mysqli_close($conn);
  }
?>
<body>

  <!-- Fixed blurred background -->
  <div class="login-bg"></div>

  <!-- Page transition overlay -->
  <div class="transition-overlay" id="overlay"></div>

  <div class="login-wrapper">

    <div class="login-card">

      <a href="index.php" class="back-link">&#8592; Back</a>
      <img src="images/superman-logo.png" class="card-logo" alt="Superman Logo">
      <h2 class="card-title">Log In</h2>
      <p class="card-subtitle">Access the Superman Archives</p>

      <?php if(!empty($error)): ?>
        <div class="error-msg"><span>&#9888;</span> <?= $error ?></div>
      <?php endif; ?>

      <?php if(isset($_SESSION['status'])): ?>
        <div class="success-msg"><?= $_SESSION['status'] ?></div>
        <?php unset($_SESSION['status']); ?>
      <?php endif; ?>

      <form name="frmLogin" action="" method="POST" class="login-form">

        <div class="form-group">
          <label for="login">Username or Email</label>
          <input type="text" name="login" id="login" placeholder="Enter your username or email" autocomplete="off">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-wrap">
            <input type="password" name="password" id="password" placeholder="Enter your password">
            <button type="button" class="toggle-pw" onclick="togglePassword()">
              <span id="pw-icon">👁</span>
            </button>
          </div>
        </div>

        <button type="submit" name="submit" class="btn-submit">Log In</button>

      </form>

      <div class="card-divider"><span>or</span></div>
      <a href="register.php" class="btn-register">Request Clearance</a>

    </div>

  </div>

  <script src="js/login.js"></script>

</body>
</html>