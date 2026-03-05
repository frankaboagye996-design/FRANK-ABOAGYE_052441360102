<?php
session_start();
include 'includes/config.php';

$sid         = $_SESSION['student_id'] ?? null;
$all_courses = get_courses();
$all_regs    = load_data(REGISTRATIONS_FILE);
$my_codes    = ($sid && isset($all_regs[$sid])) ? $all_regs[$sid] : [];
$error       = '';

// Register for a course
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {

    if (!$sid) { header('Location: login.php'); exit; }

    $code = clean($_POST['register']);

    if (in_array($code, $my_codes)) {
        $error = 'You are already enrolled in this course.';
    } elseif (count($my_codes) >= 6) {
        $error = 'You have reached the maximum of 6 courses per semester.';
    } else {
        if (!isset($all_regs[$sid])) $all_regs[$sid] = [];
        $all_regs[$sid][] = $code;
        save_data(REGISTRATIONS_FILE, $all_regs);
        header('Location: dashboard.php?msg=added');
        exit;
    }
}

$title = 'Courses — UniReg';
include 'includes/header.php';
?>

<div class="page-head">
  <h1>Available courses</h1>
  <p>Semester 1 &middot; 2024/2025 &mdash; Maximum 6 courses per student</p>
</div>

<div class="page-content">

  <?php if ($error != ''): ?>
    <div class="alert a-err" style="max-width:480px;"><?= $error ?></div>
  <?php endif; ?>

  <?php if ($sid): ?>
    <div class="alert a-info" style="max-width:480px;">
      Enrolled in <strong><?= count($my_codes) ?> of 6</strong> courses.
      <a href="dashboard.php" style="font-weight:500; margin-left:.3rem;">View dashboard &rarr;</a>
    </div>
  <?php else: ?>
    <div class="alert a-info" style="max-width:480px;">
      <a href="login.php" style="font-weight:500;">Sign in</a> or
      <a href="register.php" style="font-weight:500;">register</a> to enrol in courses.
    </div>
  <?php endif; ?>

  <div class="courses-grid">
    <?php foreach ($all_courses as $c):
      $enrolled = in_array($c['code'], $my_codes);
      $is_full  = count($my_codes) >= 6;
    ?>
    <div class="c-card">
      <div class="c-bar" style="background:<?= $c['color'] ?>;"></div>
      <div class="c-body">
        <p class="c-code"><?= $c['code'] ?></p>
        <p class="c-name"><?= $c['name'] ?></p>
        <div class="c-meta">
          <span><?= $c['schedule'] ?></span>
          <span><?= $c['lecturer'] ?></span>
          <span><?= $c['credits'] ?> credit hours</span>
        </div>

        <?php if ($enrolled): ?>
          <span class="pill pill-green">&#10003;&nbsp; Enrolled</span>

        <?php elseif (!$sid): ?>
          <a href="login.php" class="btn btn-line btn-sm" style="width:100%;">Sign in to register</a>

        <?php elseif ($is_full): ?>
          <span style="font-size:.76rem; color:var(--faint);">Maximum courses reached</span>

        <?php else: ?>
          <form method="POST">
            <input type="hidden" name="register" value="<?= $c['code'] ?>">
            <button type="submit" class="btn btn-accent btn-sm" style="width:100%;">Register</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
