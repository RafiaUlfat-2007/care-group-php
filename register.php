<?php
session_start();
require_once __DIR__ . '/config/database.php';

$errors = [];
$success = '';
$full_name = $username = $email = $phone = $address = $gender = $date_of_birth = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name     = trim($_POST['full_name'] ?? '');
    $username      = trim($_POST['username']  ?? '');
    $email         = trim($_POST['email']     ?? '');
    $phone         = trim($_POST['phone']     ?? '');
    $address       = trim($_POST['address']   ?? '');
    $gender        = trim($_POST['gender']    ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $password      = $_POST['password'] ?? '';

    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($username === '')  $errors[] = 'Username is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($phone === '')     $errors[] = 'Phone number is required.';
    if ($address === '')   $errors[] = 'Address is required.';
    if ($gender === '')    $errors[] = 'Gender is required.';
    if ($date_of_birth === '' || !DateTime::createFromFormat('Y-m-d', $date_of_birth)) {
        $errors[] = 'Valid date of birth is required.';
    }
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    if (empty($errors)) {
        $conn = get_db_connection();
        $stmt = $conn->prepare('SELECT username, email FROM patients WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($u, $em); $stmt->fetch();
            if ($u === $username) $errors[] = 'Username is already taken.';
            if ($em === $email)   $errors[] = 'Email is already registered.';
        }
        $stmt->close();

        // Handle profile photo upload (optional)
        $photo = null;
        if (empty($errors)) {
            $photoErr = '';
            $photo = handle_photo_upload('profile_photo', PATIENT_UPLOAD_DIR, 'pt_', null, $photoErr);
            if ($photo === false) { $errors[] = $photoErr; $photo = null; }
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO patients (full_name, username, email, phone, address, gender, date_of_birth, password, profile_photo) VALUES (?,?,?,?,?,?,?,?,?)');
            $ins->bind_param('sssssssss', $full_name, $username, $email, $phone, $address, $gender, $date_of_birth, $hash, $photo);
            if ($ins->execute()) {
                $success = 'Your account has been created. You can now <a href="login.php">login</a>.';
                $full_name = $username = $email = $phone = $address = $gender = $date_of_birth = '';
            } else {
                $errors[] = 'Could not create account: ' . $conn->error;
            }
            $ins->close();
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Patient Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container">
    <section class="section">
      <div class="section-title"><h2>Create a Patient Account</h2><p>Register to book appointments and manage your care.</p></div>

      <div class="auth-hero">
        <aside class="auth-side">
          <h2><i class="fa-solid fa-user-plus"></i> Join CARE</h2>
          <p>Get a single account to find specialists, book appointments and keep your medical history in one place.</p>
          <ul>
            <li><i class="fa-solid fa-check"></i> Search 100+ specialists across cities</li>
            <li><i class="fa-solid fa-check"></i> Book online &amp; track every visit</li>
            <li><i class="fa-solid fa-check"></i> Manage profile &amp; photo in one click</li>
          </ul>
        </aside>

        <div class="card">
          <?php if ($errors): ?>
            <div class="alert alert-danger"><ul class="mb-0">
              <?php foreach ($errors as $e) echo '<li>'.e($e).'</li>'; ?>
            </ul></div>
          <?php endif; ?>
          <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

          <form method="post" enctype="multipart/form-data" class="form-grid">
            <div class="form-field full-width">
              <div class="photo-upload">
                <div class="preview" id="patientPhotoPrev"><i class="fa-solid fa-user"></i></div>
                <div>
                  <label class="upload-btn" for="profile_photo"><i class="fa-solid fa-upload"></i> Upload Photo</label>
                  <input id="profile_photo" name="profile_photo" type="file" accept="image/*" hidden
                         onchange="carePreviewPhoto(this, '#patientPhotoPrev')">
                  <div class="hint">JPG, PNG, WEBP · max 2 MB (optional)</div>
                </div>
              </div>
            </div>

            <div class="form-field"><label>Full Name</label>
              <input name="full_name" type="text" value="<?php echo e($full_name); ?>" required></div>
            <div class="form-field"><label>Unique User ID</label>
              <input name="username"  type="text" value="<?php echo e($username); ?>"  required></div>
            <div class="form-field"><label>Email</label>
              <input name="email"     type="email" value="<?php echo e($email); ?>"     required></div>
            <div class="form-field"><label>Phone Number</label>
              <input name="phone"     type="tel"   value="<?php echo e($phone); ?>"     required></div>
            <div class="form-field"><label>Date of Birth</label>
              <input name="date_of_birth" type="date" value="<?php echo e($date_of_birth); ?>" required></div>
            <div class="form-field"><label>Gender</label>
              <select name="gender" required>
                <option value="">Choose gender</option>
                <option value="Male" <?php echo $gender === 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo $gender === 'Female' ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo $gender === 'Other' ? 'selected' : ''; ?>>Other</option>
              </select>
            </div>
            <div class="form-field full-width"><label>Address</label>
              <input name="address"   type="text"  value="<?php echo e($address); ?>"   required></div>
            <div class="form-field"><label>Password</label>
              <input name="password"  type="password" minlength="6" required></div>

            <div class="form-field full-width">
              <button class="btn" type="submit">Create Account</button>
            </div>
          </form>
          <p style="margin-top:1rem;color:var(--text-muted);">Already have an account? <a href="login.php" style="color:var(--primary);">Sign in</a></p>
        </div>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
