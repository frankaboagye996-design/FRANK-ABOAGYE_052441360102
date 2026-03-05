<?php
session_start();
$title = 'Student-Course-Registration-Portal';
include 'includes/header.php';
?>

<section class="hero">
  <div class="hero-inner">
    <p class="hero-kicker">2024 / 2025 &mdash; Semester One</p>
    <h1>Course registration,<br><span>made simple.</span></h1>
    <p>Create your student account, browse available courses, and manage your semester registration in one place.</p>
    <div class="hero-btns">
      <?php if (isset($_SESSION['student_id'])): ?>
        <a href="dashboard.php" class="btn btn-dark">Go to Dashboard</a>
        <a href="courses.php"   class="btn btn-line">View Courses</a>
      <?php else: ?>
        <a href="register.php" class="btn btn-dark">Create Account</a>
        <a href="courses.php"  class="btn btn-line">Browse Courses</a>
      <?php endif; ?>
    </div>

    <div style="display:flex; gap:3rem; margin-top:3.5rem; padding-top:2.5rem; border-top:1px solid var(--line); flex-wrap:wrap;">
      <div>
        <div style="font-size:1.8rem; font-weight:300; letter-spacing:-.03em; color:var(--ink);">7</div>
        <div style="font-size:.74rem; color:var(--mid); margin-top:.15rem; text-transform:uppercase; letter-spacing:.07em;">Courses</div>
      </div>
      <div>
        <div style="font-size:1.8rem; font-weight:300; letter-spacing:-.03em; color:var(--ink);">20</div>
        <div style="font-size:.74rem; color:var(--mid); margin-top:.15rem; text-transform:uppercase; letter-spacing:.07em;">Credit Hours</div>
      </div>
      <div>
        <div style="font-size:1.8rem; font-weight:300; letter-spacing:-.03em; color:var(--ink);">6</div>
        <div style="font-size:.74rem; color:var(--mid); margin-top:.15rem; text-transform:uppercase; letter-spacing:.07em;">Max per Student</div>
      </div>
    </div>
  </div>
</section>

<div class="feats">
  <div class="feat-box">
    <p class="feat-n">01</p>
    <h3>Create an account</h3>
    <p>Register with your student ID, email, and a password.</p>
  </div>
  <div class="feat-box">
    <p class="feat-n">02</p>
    <h3>Browse courses</h3>
    <p>See all available courses with schedules and credit hours.</p>
  </div>
  <div class="feat-box">
    <p class="feat-n">03</p>
    <h3>Enroll</h3>
    <p>Select the courses you want — up to six per semester.</p>
  </div>
  <div class="feat-box">
    <p class="feat-n">04</p>
    <h3>Manage</h3>
    <p>View or drop your courses any time from your dashboard.</p>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
