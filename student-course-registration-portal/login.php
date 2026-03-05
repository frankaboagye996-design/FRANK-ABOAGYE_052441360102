<?php
session_start();
include 'includes/config.php';

if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $student_id = clean($_POST['student_id'] ?? '');
    $password   =       $_POST['password']   ?? '';

    if ($student_id == '' || $password == '') {
        $error = 'Please fill in all fields.';
    } else {

        $students = load_data(STUDENTS_FILE);
        $found    = null;

        foreach ($students as $s) {
            if ($s['student_id'] == $student_id) {
                $found = $s;
                break;
            }
        }

        if ($found == null) {
            $error = 'Student ID not found.';
        } elseif (!password_verify($password, $found['password'])) {
            $error = 'Incorrect password.';
        } else {
            // Store in session — safe fallbacks for any old accounts
            $_SESSION['student_id'] = $found['student_id'];
            $_SESSION['fullname']   = $found['fullname'] ?? $found['name'] ?? 'Student';
            $_SESSION['email']      = $found['email']    ?? '';
            $_SESSION['photo']      = $found['photo']    ?? 'none';

            header('Location: dashboard.php');
            exit;
        }
    }
}

$title = 'Login — UniReg';
include 'includes/header.php';
?>

<div class="auth-wrap">
<div class="card card-sm">

  <div class="auth-top">
    <h2>Sign in</h2>
    <p>Enter your student ID and password.</p>
  </div>

  <?php if ($error != ''): ?>
    <div class="alert a-err"><?= $error ?></div>
  <?php endif; ?>

  <?php if (isset($_GET['out'])): ?>
    <div class="alert a-info">You have been signed out.</div>
  <?php endif; ?>

  <form method="POST">
    <div class="field">
      <label>Student ID</label>
      <input type="text" name="student_id" placeholder="STU2024001"
             value="<?= clean($_POST['student_id'] ?? '') ?>" required autofocus>
    </div>
    <div class="field">
      <label>Password</label>
      <input type="password" name="password" placeholder="Your password" required>
    </div>
    <button type="submit" class="btn btn-dark" style="margin-top:.25rem;">Sign in</button>
  </form>

  <div class="sep-line">or</div>
  <p class="auth-foot">No account? <a href="register.php">Create one</a></p>

</div>
</div>

<?php include 'includes/footer.php'; ?>
