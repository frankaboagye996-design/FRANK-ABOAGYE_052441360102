<?php $page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'UniReg' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $css ?? '' ?>css/style.css">
</head>
<body>

<nav>
  <a href="index.php" class="logo">UniReg</a>

  <button class="ham" id="ham" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>

  <ul class="nav-links" id="nav">
    <li><a href="index.php"   <?= $page == 'index.php'   ? 'class="on"' : '' ?>>Home</a></li>
    <li><a href="courses.php" <?= $page == 'courses.php' ? 'class="on"' : '' ?>>Courses</a></li>
    <?php if (isset($_SESSION['student_id'])): ?>
      <li><a href="dashboard.php" <?= $page == 'dashboard.php' ? 'class="on"' : '' ?>>Dashboard</a></li>
      <li><a href="logout.php" class="cta">Sign Out</a></li>
    <?php else: ?>
      <li><a href="login.php"    <?= $page == 'login.php'    ? 'class="on"' : '' ?>>Login</a></li>
      <li><a href="register.php" class="cta">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>

<script>
  document.getElementById('ham').addEventListener('click', function() {
    document.getElementById('nav').classList.toggle('open');
  });
</script>
