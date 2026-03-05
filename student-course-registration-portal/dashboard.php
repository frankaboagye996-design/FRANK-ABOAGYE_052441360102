<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

// Pull everything from session with safe fallbacks
$sid       = $_SESSION['student_id'];
$fullname  = $_SESSION['fullname'] ?? $_SESSION['name'] ?? 'Student';
$email     = $_SESSION['email']    ?? '';
$photo     = $_SESSION['photo']    ?? 'none';
$firstname = explode(' ', trim($fullname))[0];

$all_courses = get_courses();

$all_regs = load_data(REGISTRATIONS_FILE);
$my_codes = $all_regs[$sid] ?? [];

// Match codes to full course details
$my_courses = [];
foreach ($all_courses as $c) {
    if (in_array($c['code'], $my_codes)) {
        $my_courses[] = $c;
    }
}

// Count credits
$credits = 0;
foreach ($my_courses as $c) { $credits += $c['credits']; }

// Drop a course
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['drop'])) {
    $drop = clean($_POST['drop']);
    $my_codes = array_values(array_filter($my_codes, fn($c) => $c != $drop));
    $all_regs[$sid] = $my_codes;
    save_data(REGISTRATIONS_FILE, $all_regs);
    header('Location: dashboard.php?msg=dropped');
    exit;
}

$title = 'Dashboard — UniReg';
include 'includes/header.php';
?>

<div class="dash-layout">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="av">
        <?php
          $photo_path = 'uploads/' . $photo;
          if ($photo != 'none' && file_exists($photo_path)): ?>
          <img src="<?= $photo_path ?>" alt="">
        <?php else: ?>
          <?= strtoupper(substr($firstname, 0, 1)) ?>
        <?php endif; ?>
      </div>
      <div>
        <p class="u-name"><?= clean($fullname) ?></p>
        <p class="u-id"><?= clean($sid) ?></p>
      </div>
    </div>

    <ul class="snav">
      <li><a href="dashboard.php" class="on">Dashboard</a></li>
      <li><a href="courses.php">Courses</a></li>
      <li class="div"></li>
      <li><a href="logout.php" class="danger">Sign out</a></li>
    </ul>
  </aside>

  <!-- Main -->
  <div class="main-area">

    <?php if (isset($_GET['msg'])): ?>
      <?php if ($_GET['msg'] == 'dropped'): ?>
        <div class="alert a-info">Course removed from your registration.</div>
      <?php elseif ($_GET['msg'] == 'added'): ?>
        <div class="alert a-ok">Course registered successfully.</div>
      <?php endif; ?>
    <?php endif; ?>

    <!-- Welcome -->
    <div class="welcome">
      <div>
        <h2>Hello, <?= clean($firstname) ?></h2>
        <p><?= clean($email) ?></p>
      </div>
      <a href="courses.php" class="btn btn-accent btn-sm">+ Add course</a>
    </div>

    <!-- Stats -->
    <div class="stats">
      <div class="stat">
        <div class="v"><?= count($my_courses) ?></div>
        <div class="k">Enrolled</div>
      </div>
      <div class="stat">
        <div class="v"><?= $credits ?></div>
        <div class="k">Credits</div>
      </div>
      <div class="stat">
        <div class="v"><?= count($all_courses) - count($my_courses) ?></div>
        <div class="k">Available</div>
      </div>
    </div>

    <!-- Course table -->
    <div class="card" style="padding:0; overflow:hidden;">
      <div class="s-head" style="padding:1.25rem 1.5rem; border-bottom:1px solid var(--line);">
        <div>
          <h3>Registered courses</h3>
          <p>Semester 1 &middot; 2024/2025</p>
        </div>
        <a href="courses.php" class="btn btn-line btn-sm">Browse all</a>
      </div>

      <?php if (count($my_courses) == 0): ?>
        <div class="empty">
          <p>You have not registered for any courses yet.</p>
          <a href="courses.php" class="btn btn-dark" style="width:auto; display:inline-flex; padding:.55rem 1.35rem;">Browse courses</a>
        </div>

      <?php else: ?>
        <div class="t-wrap">
          <table>
            <thead>
              <tr>
                <th>Code</th>
                <th>Course</th>
                <th>Credits</th>
                <th>Lecturer</th>
                <th>Schedule</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($my_courses as $c): ?>
              <tr>
                <td><span class="pill pill-ink"><?= $c['code'] ?></span></td>
                <td style="font-weight:500;"><?= $c['name'] ?></td>
                <td><?= $c['credits'] ?> cr</td>
                <td><?= $c['lecturer'] ?></td>
                <td style="color:var(--mid);"><?= $c['schedule'] ?></td>
                <td>
                  <form method="POST" onsubmit="return confirm('Drop <?= $c['code'] ?> from your courses?')">
                    <input type="hidden" name="drop" value="<?= $c['code'] ?>">
                    <button type="submit" class="btn btn-ghost-red btn-sm">Drop</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p style="padding:.85rem 1.5rem; font-size:.76rem; color:var(--mid); border-top:1px solid var(--line);">
          <?= count($my_courses) ?> course(s) &middot; <?= $credits ?> credit hours total
        </p>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
