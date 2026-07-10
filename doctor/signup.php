<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['doctor_id'])) { header('Location: dashboard.php'); exit(); }

$errors = [];
$success = '';

$full_name = $email = $phone = $address = $gender = $age = $city = '';
$specialization = $qualification = $license_no = $experience_years = '';
$clinic_name = $clinic_address = $fee = $bio = '';

$conn = get_db_connection();
$cities = [];
$cres = @$conn->query('SELECT name FROM cities ORDER BY name');
if ($cres) { $cities = array_column($cres->fetch_all(MYSQLI_ASSOC), 'name'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name        = trim($_POST['full_name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $phone            = trim($_POST['phone'] ?? '');
    $address          = trim($_POST['address'] ?? '');
    $gender           = trim($_POST['gender'] ?? 'Male');
    $age              = trim($_POST['age'] ?? '');
    $city             = trim($_POST['city'] ?? '');
    $specialization   = trim($_POST['specialization'] ?? '');
    $qualification    = trim($_POST['qualification'] ?? '');
    $license_no       = trim($_POST['license_no'] ?? '');
    $experience_years = trim($_POST['experience_years'] ?? '0');
    $clinic_name      = trim($_POST['clinic_name'] ?? '');
    $clinic_address   = trim($_POST['clinic_address'] ?? '');
    $fee              = trim($_POST['fee'] ?? '');
    $bio              = trim($_POST['bio'] ?? '');

    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($phone === '') $errors[] = 'Phone number is required.';
    if ($address === '') $errors[] = 'Address is required.';
    if (!in_array($gender, ['Male','Female','Other'], true)) $gender = 'Male';
    if ($city === '') $errors[] = 'City is required.';
    if ($specialization === '') $errors[] = 'Specialization is required.';

    $ageVal = ($age !== '' && ctype_digit($age)) ? (int)$age : null;
    $expVal = ctype_digit($experience_years) ? (int)$experience_years : 0;
    $feeVal = ($fee !== '' && is_numeric($fee)) ? (float)$fee : null;

    if (empty($errors)) {
        $chk = $conn->prepare('SELECT doctor_id FROM doctors WHERE email = ? LIMIT 1');
        $chk->bind_param('s', $email);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) $errors[] = 'An account with this email already exists.';
        $chk->close();
    }

    $photo = null;
    if (empty($errors)) {
        $photoErr = '';
        $photo = handle_photo_upload('profile_photo', DOCTOR_UPLOAD_DIR, 'dr_', null, $photoErr);
        if ($photo === false) { $errors[] = $photoErr; $photo = null; }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $conn->prepare('INSERT INTO doctors
            (full_name, email, password, phone, address, gender, age, city,
             specialization, qualification, license_no, experience_years,
             clinic_name, clinic_address, fee, bio, profile_photo)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $ins->bind_param('ssssssissssissdss',
            $full_name, $email, $hash, $phone, $address, $gender, $ageVal, $city,
            $specialization, $qualification, $license_no, $expVal,
            $clinic_name, $clinic_address, $feeVal, $bio, $photo);
        if ($ins->execute()) {
            $success = 'Your doctor account has been created. You can now <a href="login.php">login</a>.';
            $full_name = $email = $phone = $address = $city = '';
            $specialization = $qualification = $license_no = $clinic_name = $clinic_address = $fee = $bio = '';
        } else {
            $errors[] = 'Could not create account: ' . $conn->error;
        }
        $ins->close();
    }
    $conn->close();
} else {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Doctor Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container">
    <section class="section">
      <div class="section-title"><h2>Create a Doctor Account</h2><p>Register to manage your profile, availability and appointments.</p></div>

      <div class="auth-hero">
        <aside class="auth-side">
          <h2><i class="fa-solid fa-user-doctor"></i> Join as a Doctor</h2>
          <p>Get your own dashboard to manage your professional profile, weekly availability and incoming appointment requests.</p>
          <ul>
            <li><i class="fa-solid fa-check"></i> Be discovered by patients across Pakistan</li>
            <li><i class="fa-solid fa-check"></i> Set your own available time slots</li>
            <li><i class="fa-solid fa-check"></i> Accept, reject or complete appointments</li>
          </ul>
        </aside>

        <div class="card">
          <?php if ($errors): ?>
            <div class="alert alert-danger"><ul class="mb-0">
              <?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?>
            </ul></div>
          <?php endif; ?>
          <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

          <form method="post" enctype="multipart/form-data" class="form-grid">
            <div class="form-field full-width">
              <div class="photo-upload">
                <div class="preview" id="drPhotoPrev"><i class="fa-solid fa-user-doctor"></i></div>
                <div>
                  <label class="upload-btn" for="profile_photo"><i class="fa-solid fa-upload"></i> Upload Photo</label>
                  <input id="profile_photo" name="profile_photo" type="file" accept="image/*" hidden
                         onchange="carePreviewPhoto(this, '#drPhotoPrev')">
                  <div class="hint">JPG, PNG, WEBP · max 2 MB (optional)</div>
                </div>
              </div>
            </div>

            <div class="form-field"><label>Full Name</label>
              <input name="full_name" type="text" value="<?php echo e($full_name); ?>" placeholder="Dr. Jane Doe" required></div>
            <div class="form-field"><label>Email</label>
              <input name="email" type="email" value="<?php echo e($email); ?>" required></div>
            <div class="form-field"><label>Password</label>
              <input name="password" type="password" minlength="6" required></div>
            <div class="form-field"><label>Phone Number</label>
              <input name="phone" type="tel" value="<?php echo e($phone); ?>" required></div>
            <div class="form-field full-width"><label>Address</label>
              <input name="address" type="text" value="<?php echo e($address); ?>" required></div>

            <div class="form-field"><label>Gender</label>
              <select name="gender">
                <?php foreach (['Male','Female','Other'] as $g): ?>
                  <option value="<?php echo $g; ?>"<?php echo $gender===$g?' selected':''; ?>><?php echo $g; ?></option>
                <?php endforeach; ?>
              </select></div>
            <div class="form-field"><label>Age</label>
              <input name="age" type="number" min="18" max="100" value="<?php echo e($age); ?>"></div>
            <div class="form-field"><label>City</label>
              <?php if ($cities): ?>
                <select name="city" required>
                  <option value="">-- Select city --</option>
                  <?php foreach ($cities as $c): ?>
                    <option value="<?php echo e($c); ?>"<?php echo $city===$c?' selected':''; ?>><?php echo e($c); ?></option>
                  <?php endforeach; ?>
                </select>
              <?php else: ?>
                <input name="city" type="text" value="<?php echo e($city); ?>" required>
              <?php endif; ?>
            </div>
            <div class="form-field"><label>Specialization</label>
              <input name="specialization" type="text" value="<?php echo e($specialization); ?>" placeholder="e.g. Cardiology" required></div>

            <div class="form-field"><label>Qualification</label>
              <input name="qualification" type="text" value="<?php echo e($qualification); ?>" placeholder="e.g. MBBS, FCPS"></div>
            <div class="form-field"><label>License / PMC Number</label>
              <input name="license_no" type="text" value="<?php echo e($license_no); ?>"></div>
            <div class="form-field"><label>Years of Experience</label>
              <input name="experience_years" type="number" min="0" max="70" value="<?php echo e($experience_years ?: 0); ?>"></div>
            <div class="form-field"><label>Consultation Fee (PKR)</label>
              <input name="fee" type="number" min="0" step="50" value="<?php echo e($fee); ?>"></div>

            <div class="form-field"><label>Clinic / Hospital Name</label>
              <input name="clinic_name" type="text" value="<?php echo e($clinic_name); ?>"></div>
            <div class="form-field"><label>Clinic / Hospital Address</label>
              <input name="clinic_address" type="text" value="<?php echo e($clinic_address); ?>"></div>

            <div class="form-field full-width"><label>Short Bio</label>
              <textarea name="bio" placeholder="A short professional summary patients will see on your profile."><?php echo e($bio); ?></textarea></div>

            <div class="form-field full-width">
              <button class="btn" type="submit">Create Doctor Account</button>
            </div>
          </form>
          <p style="margin-top:1rem;color:var(--text-muted);">Already registered? <a href="login.php" style="color:var(--primary);">Sign in</a></p>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
