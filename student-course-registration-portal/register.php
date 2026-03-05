<?php
session_start();
include 'includes/config.php';

if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fullname   = clean($_POST['fullname']   ?? '');
    $student_id = clean($_POST['student_id'] ?? '');
    $email      = clean($_POST['email']      ?? '');
    $password   =       $_POST['password']   ?? '';
    $confirm    =       $_POST['confirm']    ?? '';

    if ($fullname == '' || $student_id == '' || $email == '' || $password == '') {
        $error = 'All fields are required.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } elseif ($password != $confirm) {
        $error = 'Passwords do not match.';

    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';

    } else {

        $students = load_data(STUDENTS_FILE);

        foreach ($students as $s) {
            if ($s['student_id'] == $student_id) { $error = 'That Student ID is already registered.'; break; }
            if ($s['email']      == $email)       { $error = 'That email is already registered.'; break; }
        }

        if ($error == '') {

            // Optional photo upload
            $photo = 'none';

            if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                $file    = $_FILES['photo'];
                $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];

                if (!in_array($ext, $allowed)) {
                    $error = 'Photo must be JPG, PNG, or WEBP.';
                } elseif ($file['size'] > 2 * 1024 * 1024) {
                    $error = 'Photo must be under 2MB.';
                } else {
                    $photo = $student_id . '_' . time() . '.' . $ext;
                    if (!is_dir(UPLOADS_DIR)) mkdir(UPLOADS_DIR, 0755, true);
                    move_uploaded_file($file['tmp_name'], UPLOADS_DIR . $photo);
                }
            }
        }

        if ($error == '') {
            $students[] = [
                'fullname'   => $fullname,
                'student_id' => $student_id,
                'email'      => $email,
                'photo'      => $photo,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
            ];
            save_data(STUDENTS_FILE, $students);
            $success = 'Account created. You can now sign in.';
        }
    }
}

$title = 'Register — UniReg';
include 'includes/header.php';
?>

<div class="auth-wrap">
<div class="card card-md">

  <div class="auth-top">
    <h2>Create account</h2>
    <p>Fill in your details below to get started.</p>
  </div>

  <?php if ($error != ''): ?>
    <div class="alert a-err"><?= $error ?></div>
  <?php endif; ?>

  <?php if ($success != ''): ?>
    <div class="alert a-ok">
      <?= $success ?> &nbsp;<a href="login.php">Sign in &rarr;</a>
    </div>
  <?php else: ?>

  <form method="POST" enctype="multipart/form-data">

    <div class="field">
      <label>Full name</label>
      <input type="text" name="fullname" placeholder="e.g. Kwame Asante"
             value="<?= clean($_POST['fullname'] ?? '') ?>" required>
    </div>

    <div class="two">
      <div class="field">
        <label>Student ID</label>
        <input type="text" name="student_id" placeholder="STU2024001"
               value="<?= clean($_POST['student_id'] ?? '') ?>" required>
      </div>
      <div class="field">
        <label>Email address</label>
        <input type="email" name="email" placeholder="you@email.com"
               value="<?= clean($_POST['email'] ?? '') ?>" required>
      </div>
    </div>

    <div class="field">
      <label>Profile photo <span style="font-weight:400; color:var(--faint);">(optional)</span></label>
      <input type="file" name="photo" accept="image/*">
      <p class="hint">JPG or PNG &middot; max 2MB</p>
    </div>

    <div class="two">
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" placeholder="Min. 6 characters" required>
      </div>
      <div class="field">
        <label>Confirm password</label>
        <input type="password" name="confirm" placeholder="Repeat password" required>
      </div>
    </div>

    <button type="submit" class="btn btn-dark" style="margin-top:.25rem;">Create account</button>
  </form>

  <p class="auth-foot">Already have an account? <a href="login.php">Sign in</a></p>

  <?php endif; ?>
</div>
</div>

<?php include 'includes/footer.php'; ?>
