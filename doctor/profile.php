<?php
require_once __DIR__ . '/config.php';
require_doctor_login();

$conn = get_db_connection();
$doctorId = (int)$_SESSION['doctor_id'];
$errors = [];
$success = '';

$cities = [];
$cres = @$conn->query('SELECT name FROM cities ORDER BY name');
if ($cres) { $cities = array_column($cres->fetch_all(MYSQLI_ASSOC), 'name'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name        = trim($_POST['full_name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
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
    $new_password     = $_POST['new_password'] ?? '';

    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($phone === '') $errors[] = 'Phone number is required.';
    if ($address === '') $errors[] = 'Address is required.';
    if (!in_array($gender, ['Male','Female','Other'], true)) $gender = 'Male';
    if ($city === '') $errors[] = 'City is required.';
    if ($specialization === '') $errors[] = 'Specialization is required.';
    if ($new_password !== '' && strlen($new_password) < 6) $errors[] = 'New password must be at least 6 characters.';

    $ageVal = ($age !== '' && ctype_digit($age)) ? (int)$age : null;
    $expVal = ctype_digit($experience_years) ? (int)$experience_years : 0;
    $feeVal = ($fee !== '' && is_numeric($fee)) ? (float)$fee : null;

    if (empty($errors)) {
        $chk = $conn->prepare('SELECT doctor_id FROM doctors WHERE email = ? AND doctor_id <> ? LIMIT 1');
        $chk->bind_param('si', $email, $doctorId);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) $errors[] = 'Another doctor account already uses this email.';
        $chk->close();
    }

    // Current photo (needed so we can keep / replace / delete it correctly)
    $cur = $conn->prepare('SELECT profile_photo FROM doctors WHERE doctor_id = ?');
    $cur->bind_param('i', $doctorId);
    $cur->execute();
    $cur->bind_result($currentPhoto);
    $cur->fetch();
    $cur->close();

    $newPhoto = $currentPhoto;
    if (empty($errors)) {
        $photoErr = '';
        $r = handle_photo_upload('profile_photo', DOCTOR_UPLOAD_DIR, 'dr_', $currentPhoto, $photoErr);
        if ($r === false) $errors[] = $photoErr; else $newPhoto = $r;
    }

    if (empty($errors)) {
        if ($new_password !== '') {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE doctors SET full_name=?, email=?, phone=?, address=?, gender=?, age=?, city=?,
                specialization=?, qualification=?, license_no=?, experience_years=?,
                clinic_name=?, clinic_address=?, fee=?, bio=?, profile_photo=?, password=?
                WHERE doctor_id=?');
            $stmt->bind_param('sssssissssissdsssi',
                $full_name, $email, $phone, $address, $gender, $ageVal, $city,
                $specialization, $qualification, $license_no, $expVal,
                $clinic_name, $clinic_address, $feeVal, $bio, $newPhoto, $hash, $doctorId);
        } else {
            $stmt = $conn->prepare('UPDATE doctors SET full_name=?, email=?, phone=?, address=?, gender=?, age=?, city=?,
                specialization=?, qualification=?, license_no=?, experience_years=?,
                clinic_name=?, clinic_address=?, fee=?, bio=?, profile_photo=?
                WHERE doctor_id=?');
            $stmt->bind_param('sssssissssissdssi',
                $full_name, $email, $phone, $address, $gender, $ageVal, $city,
                $specialization, $qualification, $license_no, $expVal,
                $clinic_name, $clinic_address, $feeVal, $bio, $newPhoto, $doctorId);
        }
        if ($stmt->execute()) {
            $success = 'Profile updated successfully.';
            $_SESSION['doctor_name'] = $full_name;
        } else {
            $errors[] = 'Could not save profile: ' . $conn->error;
        }
        $stmt->close();
    }
}

$doctor = current_doctor($conn);
if (!$doctor) { header('Location: login.php'); exit(); }
$conn->close();

// If the form was submitted but failed validation, show what the doctor
// just typed instead of silently reverting to the old saved values.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($errors)) {
    $doctor = array_merge($doctor, [
        'full_name' => $full_name, 'email' => $email, 'phone' => $phone, 'address' => $address,
        'gender' => $gender, 'age' => $ageVal, 'city' => $city, 'specialization' => $specialization,
        'qualification' => $qualification, 'license_no' => $license_no, 'experience_years' => $expVal,
        'clinic_name' => $clinic_name, 'clinic_address' => $clinic_address, 'fee' => $feeVal, 'bio' => $bio,
        'profile_photo' => $newPhoto,
    ]);
}

$photoUrl = doctor_photo_url($doctor);
$__active = 'profile';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Group | Doctor Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title"><h2>Doctor Profile</h2><p>Manage how patients see you, and keep your details up to date.</p></div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>

      <section>
        <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
        <?php if ($errors): ?>
          <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>'.e($er).'</li>'; ?></ul></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <div class="card" style="margin-bottom:1rem;">
            <h4 style="margin-top:0;">Profile Photo</h4>
            <div class="photo-upload">
              <div class="preview" id="drPreview" style="overflow:hidden;">
                <img src="<?php echo e($photoUrl); ?>" alt="Preview">
              </div>
              <div>
                <label class="upload-btn" for="profile_photo"><i class="fa-solid fa-camera"></i> Change Photo</label>
                <input id="profile_photo" name="profile_photo" type="file" accept="image/*" hidden
                       onchange="carePreviewPhoto(this, '#drPreview')">
                <div class="hint">JPG, PNG, WEBP · max 2 MB</div>
              </div>
            </div>
          </div>

          <div class="card" style="margin-bottom:1rem;">
            <h4 style="margin-top:0;">Personal Details</h4>
            <div class="form-grid">
              <div class="form-field"><label>Full Name</label>
                <input name="full_name" type="text" value="<?php echo e($doctor['full_name']); ?>" required></div>
              <div class="form-field"><label>Email</label>
                <input name="email" type="email" value="<?php echo e($doctor['email']); ?>" required></div>
              <div class="form-field"><label>Phone Number</label>
                <input name="phone" type="tel" value="<?php echo e($doctor['phone']); ?>" required></div>
              <div class="form-field full-width"><label>Address</label>
                <input name="address" type="text" value="<?php echo e($doctor['address']); ?>" required></div>
              <div class="form-field"><label>Gender</label>
                <select name="gender">
                  <?php foreach (['Male','Female','Other'] as $g): ?>
                    <option value="<?php echo $g; ?>"<?php echo $doctor['gender']===$g?' selected':''; ?>><?php echo $g; ?></option>
                  <?php endforeach; ?>
                </select></div>
              <div class="form-field"><label>Age</label>
                <input name="age" type="number" min="18" max="100" value="<?php echo e($doctor['age']); ?>"></div>
              <div class="form-field"><label>City</label>
                <?php if ($cities): ?>
                  <select name="city" required>
                    <?php foreach ($cities as $c): ?>
                      <option value="<?php echo e($c); ?>"<?php echo $doctor['city']===$c?' selected':''; ?>><?php echo e($c); ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  <input name="city" type="text" value="<?php echo e($doctor['city']); ?>" required>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="card" style="margin-bottom:1rem;">
            <h4 style="margin-top:0;">Professional Information</h4>
            <div class="form-grid">
              <div class="form-field"><label>Specialization</label>
                <input name="specialization" type="text" value="<?php echo e($doctor['specialization']); ?>" required></div>
              <div class="form-field"><label>Qualification</label>
                <input name="qualification" type="text" value="<?php echo e($doctor['qualification']); ?>" placeholder="e.g. MBBS, FCPS"></div>
              <div class="form-field"><label>License / PMC Number</label>
                <input name="license_no" type="text" value="<?php echo e($doctor['license_no']); ?>"></div>
              <div class="form-field"><label>Years of Experience</label>
                <input name="experience_years" type="number" min="0" max="70" value="<?php echo e($doctor['experience_years']); ?>"></div>
              <div class="form-field full-width"><label>Short Bio</label>
                <textarea name="bio"><?php echo e($doctor['bio']); ?></textarea></div>
            </div>
          </div>

          <div class="card" style="margin-bottom:1rem;">
            <h4 style="margin-top:0;">Clinic / Hospital Information</h4>
            <div class="form-grid">
              <div class="form-field"><label>Clinic / Hospital Name</label>
                <input name="clinic_name" type="text" value="<?php echo e($doctor['clinic_name']); ?>"></div>
              <div class="form-field"><label>Consultation Fee (PKR)</label>
                <input name="fee" type="number" min="0" step="50" value="<?php echo e($doctor['fee']); ?>"></div>
              <div class="form-field full-width"><label>Clinic / Hospital Address</label>
                <input name="clinic_address" type="text" value="<?php echo e($doctor['clinic_address']); ?>"></div>
            </div>
          </div>

          <div class="card" style="margin-bottom:1rem;">
            <h4 style="margin-top:0;">Change Password</h4>
            <div class="form-grid">
              <div class="form-field full-width"><label>New Password</label>
                <input name="new_password" type="password" minlength="6" placeholder="Leave blank to keep your current password"></div>
            </div>
          </div>

          <button type="submit" class="btn">Save Changes</button>
        </form>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
