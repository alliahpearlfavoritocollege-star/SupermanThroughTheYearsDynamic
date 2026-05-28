<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Edit Profile — Superman Through the Years</title>
    <link rel="stylesheet" href="css/edit_profile.css">
    <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<?php
session_start();

if(!isset($_SESSION['user_id'])) {
  header('location: login.php');
  exit();
}

$success = '';
$error   = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {

  require_once "connection/db.php";

  $user_id     = $_SESSION['user_id'];
  $new_username= mysqli_real_escape_string($conn, $_POST['username']);
  $new_password= $_POST['new_password'];
  $confirm_pw  = $_POST['confirm_password'];
  $current_pw  = $_POST['current_password'];

  //REMOVE PROFILE PICTURE
  if(isset($_POST['remove_pic'])) {
    $check = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'");
    $user  = mysqli_fetch_assoc($check);
    if(!empty($user['profile_pic'])) {
      $old_path = '/Applications/XAMPP/xamppfiles/htdocs/SUPERMAN-AMDG-OEL/uploads/profile_pics/'.$user['profile_pic'];
      if(file_exists($old_path)) unlink($old_path);
    }
    mysqli_query($conn, "UPDATE users SET profile_pic=NULL WHERE user_id='$user_id'");
    $_SESSION['profile_pic'] = '';
    $success = "Profile picture removed successfully!";
    header('Location: edit_profile.php');
    exit();
  }

  //Fetch current user data
  $check = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'");
  $user  = mysqli_fetch_assoc($check);

  $profile_pic = $user['profile_pic'];
  $has_pic_upload = isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0;
  $has_username_change = $new_username !== $user['username'];
  $has_password_change = !empty($new_password);

  //Uploading a profile picture 
  if($has_pic_upload && !$has_username_change && !$has_password_change) {
    $allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $filename  = $_FILES['profile_pic']['name'];
    $file_ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $file_size = $_FILES['profile_pic']['size'];

    if(!in_array($file_ext, $allowed)) {
      $error = "Only JPG, PNG, GIF, and WEBP files are allowed.";
    } else if($file_size > 2 * 1024 * 1024) {
      $error = "File size must be under 2MB.";
    } else {
      $old_pic_path = $_SERVER['DOCUMENT_ROOT'].'/SUPERMAN-AMDG-OEL/uploads/profile_pics/'.$user['profile_pic'];
      if(!empty($user['profile_pic']) && file_exists($old_pic_path)) {
        unlink($old_pic_path);
      }
      $new_filename = 'user_'.$user_id.'_'.time().'.'.$file_ext;
      move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/profile_pics/".$new_filename);
      $profile_pic = $new_filename;
      mysqli_query($conn, "UPDATE users SET profile_pic='$profile_pic' WHERE user_id='$user_id'");
      $_SESSION['profile_pic'] = $profile_pic;
      $success = "Profile picture updated successfully!";
    }

  // Changing username or password requires current password
  } else if($has_username_change || $has_password_change) {

    if(empty($current_pw)) {
      $error = "Current password is required to change username or password.";
    } else if(!password_verify($current_pw, $user['password_hash'])) {
      $error = "Current password is incorrect.";
    } else {

      //Check username duplicate
      $check_username = mysqli_query($conn, "SELECT * FROM users WHERE username='$new_username' AND user_id != '$user_id'");
      if(mysqli_num_rows($check_username) > 0) {
        $error = "Username already taken. Please choose another.";
      } else {

        //Handle profile pic if also uploading
        if($has_pic_upload) {
          $allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
          $filename  = $_FILES['profile_pic']['name'];
          $file_ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
          $file_size = $_FILES['profile_pic']['size'];

          if(!in_array($file_ext, $allowed)) {
            $error = "Only JPG, PNG, GIF, and WEBP files are allowed.";
          } else if($file_size > 2 * 1024 * 1024) {
            $error = "File size must be under 2MB.";
          } else {
            $old_pic_path2 = $_SERVER['DOCUMENT_ROOT'].'/SUPERMAN-AMDG-OEL/uploads/profile_pics/'.$user['profile_pic'];
            if(!empty($user['profile_pic']) && file_exists($old_pic_path2)) {
              unlink($old_pic_path2);
            }
            $new_filename  = 'user_'.$user_id.'_'.time().'.'.$file_ext;
            $upload_dir2   = '/Applications/XAMPP/xamppfiles/htdocs/SUPERMAN-AMDG-OEL/uploads/profile_pics/';
            $upload_path2  = $upload_dir2.$new_filename;
            if(!is_dir($upload_dir2)) { mkdir($upload_dir2, 0777, true); }
            if(move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path2)) {
              $profile_pic = $new_filename;
            } else {
              $error = "Upload failed. Folder: ".$upload_dir2;
            }
          }
        }

        if(empty($error)) {
          if(empty($new_password)) {
            mysqli_query($conn, "UPDATE users SET username='$new_username', profile_pic='$profile_pic' WHERE user_id='$user_id'");
            $_SESSION['username']    = $new_username;
            $_SESSION['profile_pic'] = $profile_pic;
            $success = "Profile updated successfully!";
          } else {
            if($new_password !== $confirm_pw) {
              $error = "New passwords do not match.";
            } else if(strlen($new_password) < 6) {
              $error = "New password must be at least 6 characters.";
            } else {
              $hashed = password_hash($new_password, PASSWORD_DEFAULT);
              mysqli_query($conn, "UPDATE users SET username='$new_username', password_hash='$hashed', profile_pic='$profile_pic' WHERE user_id='$user_id'");
              $_SESSION['username']    = $new_username;
              $_SESSION['profile_pic'] = $profile_pic;
              $success = "Profile updated successfully!";
            }
          }
        }
      }
    }

  } else {
    $error = "No changes detected.";
  }
}

require_once "connection/db.php";
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE user_id='".$_SESSION['user_id']."'");
$user        = mysqli_fetch_assoc($user_result);
$username    = $_SESSION['username'];
?>
<body>

  <div class="transition-overlay" id="overlay"></div>

  <div class="hamburger-btn" id="hamburgerBtn" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>

  <div class="side-menu" id="sideMenu">
    <div class="side-menu-header">
      <img src="images/superman-logo.png" alt="Logo" class="menu-logo">
      <span class="menu-title">Superman</span>
    </div>
    <nav class="menu-nav">
      <a href="home.php" class="menu-item">&#127968; Home</a>
      <a href="memorabilia.php" class="menu-item">&#127942; Memorabilia</a>
      <a href="across.php" class="menu-item">&#127760; Across the Globe</a>
      <a href="watch.php" class="menu-item">&#127902; Watch</a>
      <a href="dashboard.php" class="menu-item active">&#128100; My Dashboard</a>
    </nav>
    <div class="menu-footer">
      <?php if($_SESSION['role_id'] == 1): ?>
      <a href="admin/dashboard.php" class="sidebar-item sidebar-admin-link">&#9881; Admin Panel</a>
      <?php endif; ?>
      <span class="menu-user">&#128100; <?= htmlspecialchars($username) ?></span>
      <a href="logout.php" class="menu-logout">Log Out</a>
    </div>
  </div>

  <div class="menu-backdrop" id="menuBackdrop" onclick="toggleMenu()"></div>

  <main class="main-content">

    <a href="dashboard.php" class="btn-back">&#8592; Back to Dashboard</a>

    <div class="profile-wrap">

      <div class="profile-header">
        <div class="avatar-wrap">
          <?php if(!empty($user['profile_pic'])): ?>
            <img src="/SUPERMAN-AMDG-OEL/uploads/profile_pics/<?= htmlspecialchars($user['profile_pic']) ?>?v=<?= time() ?>" class="profile-avatar-img" alt="Profile Picture" onerror="this.style.display='none'; document.getElementById('fallbackAvatar').style.display='flex';">
            <div class="profile-avatar-placeholder" id="fallbackAvatar" style="display:none;">&#128100;</div>
          <?php else: ?>
            <div class="profile-avatar-placeholder" id="fallbackAvatar">&#128100;</div>
          <?php endif; ?>
        </div>
        <div>
          <h1 class="profile-title">Edit Profile</h1>
          <p class="profile-subtitle">Update your username, password or profile picture</p>
        </div>
      </div>

      <?php if(!empty($success)): ?>
        <div class="alert alert-success">&#10003; <?= $success ?></div>
      <?php endif; ?>
      <?php if(!empty($error)): ?>
        <div class="alert alert-error">&#9888; <?= $error ?></div>
      <?php endif; ?>

      <div class="profile-card">
        <form name="frmEditProfile" action="" method="POST" enctype="multipart/form-data" class="profile-form">

          <!-- Profile Picture -->
          <div class="form-section">
            <h3 class="form-section-title">Profile Picture <span class="optional">(no password needed)</span></h3>
            <div class="upload-wrap">
              <div class="upload-preview" id="uploadPreview">
                <?php if(!empty($user['profile_pic'])): ?>
                  <img src="/SUPERMAN-AMDG-OEL/uploads/profile_pics/<?= htmlspecialchars($user['profile_pic']) ?>?v=<?= time() ?>" id="previewImg" alt="Preview">
                  <span id="uploadPlaceholder" style="display:none;"></span>
                <?php else: ?>
                  <span class="upload-placeholder" id="uploadPlaceholder">&#128247;</span>
                  <img src="" id="previewImg" style="display:none;" alt="Preview">
                <?php endif; ?>
              </div>
              <div class="upload-info">
                <label for="profile_pic" class="btn-upload">&#128247; Choose Photo</label>
                <input type="file" name="profile_pic" id="profile_pic" accept="image/*" onchange="previewImage(this)" style="display:none;">
                <?php if(!empty($user['profile_pic'])): ?>
                <button type="submit" name="remove_pic" value="1" class="btn-remove-pic" onclick="return confirm('Remove profile picture?')">&#10005; Remove Photo</button>
                <?php endif; ?>
                <span class="form-hint">JPG, PNG, GIF or WEBP · Max 2MB</span>
                <span class="form-hint" style="color:#6ab3f5;">&#9432; Picture saves without entering password</span>
              </div>
            </div>
          </div>

          <!-- Account Info -->
          <div class="form-section">
            <h3 class="form-section-title">Account Info <span class="optional">(requires current password)</span></h3>
            <div class="form-group">
              <label>Email</label>
              <input type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled class="input-disabled">
              <span class="form-hint">Email cannot be changed</span>
            </div>
            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" placeholder="Enter new username">
            </div>
          </div>

          <!-- Change Password -->
          <div class="form-section">
            <h3 class="form-section-title">Change Password <span class="optional">(optional)</span></h3>
            <div class="form-group">
              <label>New Password</label>
              <div class="password-wrap">
                <input type="password" name="new_password" id="new_password" placeholder="Leave blank to keep current password">
                <button type="button" class="toggle-pw" onclick="togglePassword('new_password', 'icon1')"><span id="icon1">&#128065;</span></button>
              </div>
            </div>
            <div class="form-group">
              <label>Confirm New Password</label>
              <div class="password-wrap">
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Repeat new password">
                <button type="button" class="toggle-pw" onclick="togglePassword('confirm_password', 'icon2')"><span id="icon2">&#128065;</span></button>
              </div>
            </div>
          </div>

          <!-- Verify Identity -->
          <div class="form-section">
            <h3 class="form-section-title">Verify Identity <span class="optional">(only for username/password changes)</span></h3>
            <div class="form-group">
              <label>Current Password</label>
              <div class="password-wrap">
                <input type="password" name="current_password" id="current_password" placeholder="Enter your current password">
                <button type="button" class="toggle-pw" onclick="togglePassword('current_password', 'icon3')"><span id="icon3">&#128065;</span></button>
              </div>
              <span class="form-hint">Required only when changing username or password</span>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Save Changes</button>
            <a href="dashboard.php" class="btn-cancel">Cancel</a>
          </div>

        </form>
      </div>

    </div>

  </main>

  <script src="js/edit_profile.js"></script>

</body>
</html>