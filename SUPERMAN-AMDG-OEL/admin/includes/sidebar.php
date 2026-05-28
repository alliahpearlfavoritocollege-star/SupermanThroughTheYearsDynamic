<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
  <div class="sidebar-header">
    <img src="../images/superman-logo.png" alt="Logo" class="sidebar-logo">
    <span class="sidebar-title">Admin</span>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="sidebar-item <?= $current == 'dashboard.php' ? 'active' : '' ?>">&#9632; Dashboard</a>
    <a href="media.php" class="sidebar-item <?= in_array($current, ['media.php','add_media.php','edit_media.php']) ? 'active' : '' ?>">&#127902; Media</a>
    <a href="memorabilia.php" class="sidebar-item <?= in_array($current, ['memorabilia.php','add_memorabilia.php','edit_memorabilia.php']) ? 'active' : '' ?>">&#127942; Memorabilia</a>
    <a href="videos.php" class="sidebar-item <?= in_array($current, ['videos.php','add_video.php','edit_video.php']) ? 'active' : '' ?>">&#127902; Videos</a>
    <a href="actors.php" class="sidebar-item <?= $current == 'actors.php' ? 'active' : '' ?>">&#127914; Actors</a>
    <a href="eras.php" class="sidebar-item <?= $current == 'eras.php' ? 'active' : '' ?>">&#128336; Eras</a>
    <a href="users.php" class="sidebar-item <?= $current == 'users.php' ? 'active' : '' ?>">&#128100; Users</a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-divider"></div>
    <a href="../home.php" class="sidebar-item sidebar-back-site">&#127968; View Website</a>
    <a href="../logout.php" class="sidebar-logout">&#9888; Log Out</a>
  </div>
</aside>