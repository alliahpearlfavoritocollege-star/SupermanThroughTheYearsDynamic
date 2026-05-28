<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Register — Superman Through the Years</title>
  <link rel="stylesheet" href="css/register.css">
  <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
  session_start();
  $error   = '';
  $success = '';

  // Redirect if already logged in
  if(isset($_SESSION['user_id'])) {
    header('location: home.php');
    exit();
  }

  // REGISTER
  if(isset($_POST['register'])) {
    require_once "connection/db.php";

    $username   = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email      = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password   = trim($_POST['password']);
    $confirm_pw = trim($_POST['confirm_password']);

    if(empty($username) || empty($email) || empty($password) || empty($confirm_pw)) {
      $error = "All fields are required.";
    } else if($password !== $confirm_pw) {
      $error = "Passwords do not match.";
    } else if(strlen($password) < 6) {
      $error = "Password must be at least 6 characters.";
    } else {
      $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
      if(mysqli_num_rows($check) > 0) {
        $error = "Username already taken. Please choose another.";
      } else {
        $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($checkEmail) > 0) {
          $error = "Email already registered. Please use another.";
        } else {
          $hashed_password = password_hash($password, PASSWORD_DEFAULT);

          mysqli_query($conn, "INSERT INTO users (username, email, password_hash, role_id, created_at)
          VALUES ('$username', '$email', '$hashed_password', 2, NOW())");

          $_SESSION['status'] = "Account created successfully! Please sign in.";
          mysqli_close($conn);
          header('location: login.php');
          exit();
        }
      }
    }
    mysqli_close($conn);
  }
?>
<body>

  <!-- Fixed blurred background -->
  <div class="register-bg"></div>

  <!-- Page transition overlay -->
  <div class="transition-overlay" id="overlay"></div>

  <div class="register-wrapper">

    <div class="register-card">

      <a href="index.php" class="back-link">&#8592; Back</a>
      <img src="images/superman-logo.png" class="card-logo" alt="Superman Logo">
      <h2 class="card-title">Request Clearance</h2>
      <p class="card-subtitle">Create your account to access the Archives</p>

      <?php if(!empty($error)): ?>
        <div class="error-msg"><span>&#9888;</span> <?= $error ?></div>
      <?php endif; ?>

      <form name="frmRegister" action="" method="POST" class="register-form">

        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" name="username" id="username" placeholder="Choose a username" autocomplete="off">
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" name="email" id="email" placeholder="Enter your email" autocomplete="off">
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-wrap">
            <input type="password" name="password" id="password" placeholder="Create a password">
            <button type="button" class="toggle-pw" onclick="togglePassword('password', 'pw-icon1')">
              <span id="pw-icon1">👁</span>
            </button>
          </div>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <div class="password-wrap">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Repeat your password">
            <button type="button" class="toggle-pw" onclick="togglePassword('confirm_password', 'pw-icon2')">
              <span id="pw-icon2">👁</span>
            </button>
          </div>
        </div>

        <button type="submit" name="register" class="btn-submit">Create Account</button>

      </form>

      <div class="card-divider"><span>or</span></div>
      <a href="login.php" class="btn-login">Already have an account? Sign In</a>

    </div>

  </div>

  <script src="js/register.js"></script>

</body>
</html>