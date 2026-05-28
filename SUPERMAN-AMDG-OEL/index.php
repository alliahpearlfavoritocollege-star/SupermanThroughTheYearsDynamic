<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <title>Superman Through the Years</title>
    <link rel="stylesheet" href="css/welcome.css">
    <link rel="icon" type="image/png" href="images/superman-logo.png">
</head>
<body>

 <!-- Page blur -->
  <div class="hero-bg"></div>

  <!-- Page transition overlay -->
  <div class="transition-overlay" id="overlay"></div>

  <!-- SECTION 1: Hero / Intro -->
  <section id="hero">

    <div class="hero-content">
      <span class="top-badge">Fortress of Solitude Archives</span>

      <h1 class="hero-title">
        <span class="t1">Superman</span>
        <span class="t2">Through the Years</span>
      </h1>

      <p class="hero-sub">
        Explore the legacy of the Man of Tomorrow. From Action Comics #1 to the
        modern silver screen, witness the evolution of the world's greatest hero.
      </p>
    </div>

    <div class="scroll-hint">
      <span>Scroll to Uncover</span>
      <div class="scroll-arrow">&#8595;</div>
    </div>

  </section>

  <!-- SECTION 2: Login prompt -->
  <section id="login-section">

    <div class="login-card">

      <img src="images/superman-logo.png" class="card-shield" alt="Superman Logo">

      <h2 class="card-title">Restricted Access</h2>
      <p class="card-subtitle">
        The historical archives require authentication.<br>
        Identify yourself to proceed.
      </p>

      <a href="login.php" class="btn-signin" onclick="goTo('login.php'); return false;">
        Log In
      </a>

      <div class="card-divider"><span>or</span></div>

      <a href="register.php" class="btn-register" onclick="goTo('register.php'); return false;">
        Request Clearance
      </a>

    </div>

  </section>

  <script src="js/welcome.js"></script>

</body>
</html>