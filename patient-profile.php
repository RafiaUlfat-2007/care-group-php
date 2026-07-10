<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['patient_id'])) { header('Location: login.php'); exit; }

$errors = []; $success = '';
$conn = get_db_connection();
$__active = 'profile';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $gender    = trim($_POST['gender'] ?? '');
    $dob       = trim($_POST['dob'] ?? '');

    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($username === '')  $errors[] = 'Username is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if ($phone === '')   $errors[] = 'Phone is required.';
    if ($address === '') $errors[] = 'Address is required.';

    if (empty($errors)) {
        $checkUsername = $conn->prepare('SELECT patient_id FROM patients WHERE username = ? AND patient_id <> ? LIMIT 1');
        $checkUsername->bind_param('si', $username, $_SESSION['patient_id']);
        $checkUsername->execute();
        $checkUsername->store_result();
        if ($checkUsername->num_rows > 0) {
            $errors[] = 'Username is already taken. Please choose another.';
        }
        $checkUsername->close();
    }

    // Fetch current photo first
    $cur = $conn->prepare('SELECT profile_photo FROM patients WHERE patient_id=?');
    $cur->bind_param('i', $_SESSION['patient_id']);
    $cur->execute();
    $cur->bind_result($currentPhoto); $cur->fetch(); $cur->close();

    $newPhoto = $currentPhoto; $photoErr = '';
    if (empty($errors)) {
        $r = handle_photo_upload('profile_photo', PATIENT_UPLOAD_DIR, 'pt_', $currentPhoto, $photoErr);
        if ($r === false) $errors[] = $photoErr; else $newPhoto = $r;
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE patients SET full_name=?, username=?, email=?, phone=?, address=?, gender=?, date_of_birth=?, profile_photo=? WHERE patient_id=?');
        $dobVal = $dob !== '' ? $dob : null;
        $genVal = $gender !== '' ? $gender : null;
        $stmt->bind_param('ssssssssi', $full_name, $username, $email, $phone, $address, $genVal, $dobVal, $newPhoto, $_SESSION['patient_id']);
        if ($stmt->execute()) {
            $success = 'Profile updated successfully.';
            $_SESSION['username'] = $username;
        } else {
            $errors[] = 'Could not save profile.';
        }
        $stmt->close();
    }
}

$q = $conn->prepare('SELECT full_name, username, email, phone, address, gender, date_of_birth, profile_photo, created_at FROM patients WHERE patient_id=?');
$q->bind_param('i', $_SESSION['patient_id']);
$q->execute();
$q->bind_result($full_name, $username, $email, $phone, $address, $gender, $dob, $photo, $created_at);
if (!$q->fetch()) { header('Location: login.php'); exit; }
$q->close(); $conn->close();

$photoUrl = ($photo && file_exists(PATIENT_UPLOAD_DIR . $photo))
    ? PATIENT_UPLOAD_URL . $photo
    : 'images/patient_placeholder.jpg';

// Set variables for sidebar include
$patient_full_name = $full_name;
$patient_username = $username;
$patient_address = $address;
$patient_photo_url = $photoUrl;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Group | Patient Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title"><h2>Patient Profile</h2><p>Manage your personal and account information.</p></div>

    <div class="layout-two-col">
      <?php include 'includes/patient_sidebar.php'; ?>

      <section class="card">
        <h4>Personal Information</h4>
        <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
        <?php if ($errors): ?>
          <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>'.e($e).'</li>'; ?></ul></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <div class="photo-upload" style="margin-bottom:1rem;">
            <div class="preview" id="ptPreview" style="overflow:hidden;">
              <img src="<?php echo e($photoUrl); ?>" alt="Preview">
            </div>
            <div>
              <label class="upload-btn" for="profile_photo"><i class="fa-solid fa-camera"></i> Change Photo</label>
              <input id="profile_photo" name="profile_photo" type="file" accept="image/*" hidden
                     onchange="carePreviewPhoto(this, '#ptPreview'); carePreviewPhoto(this, '#ptPreviewImgWrap');">
              <div class="hint">JPG, PNG, WEBP · max 2 MB</div>
            </div>
            <span id="ptPreviewImgWrap" style="display:none;"></span>
          </div>

          <div class="form-grid">
            <div class="form-field"><label>Full Name</label>
              <input name="full_name" type="text" value="<?php echo e($full_name); ?>" required></div>
            <div class="form-field"><label>Username</label>
              <input name="username" type="text" value="<?php echo e($username); ?>" required></div>
            <div class="form-field"><label>Email</label>
              <input name="email" type="email" value="<?php echo e($email); ?>" required></div>
            <div class="form-field"><label>Phone</label>
              <input name="phone" type="tel" value="<?php echo e($phone); ?>" required></div>
            <div class="form-field full-width"><label>Address</label>
              <input name="address" type="text" value="<?php echo e($address); ?>" required></div>
            <div class="form-field"><label>Gender</label>
              <select name="gender">
                <option value="">Select</option>
                <?php foreach (['Male','Female','Other'] as $g): ?>
                  <option value="<?php echo $g; ?>"<?php echo $gender===$g?' selected':''; ?>><?php echo $g; ?></option>
                <?php endforeach; ?>
              </select></div>
            <div class="form-field"><label>Date of Birth</label>
              <input name="dob" type="date" value="<?php echo e($dob); ?>"></div>
          </div>
          <button type="submit" class="btn" style="margin-top:1rem;">Save Changes</button>
        </form>
      </section>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
