<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    flash('error', 'Invalid doctor selected.');
    header('Location: doctors.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT doctor_id, full_name, email, phone, address, city, specialization, qualification, experience_years, profile_photo FROM doctors WHERE doctor_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$doctor) {
    flash('error', 'Doctor not found.');
    header('Location: doctors.php');
    exit();
}

$cities = [];
$result = $conn->query('SELECT city_id, name FROM cities WHERE is_active = 1 ORDER BY name ASC');
if ($result) {
    $cities = $result->fetch_all(MYSQLI_ASSOC);
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $experience = intval($_POST['experience_years'] ?? 0);
    $password = trim($_POST['password'] ?? '');

    if ($full_name === '' || $email === '' || $phone === '' || $address === '' || $city === '' || $specialization === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide a valid email address.';
    } else {
        $photo = $doctor['profile_photo'];
        $newPhoto = handle_photo_upload('profile_image', DOCTOR_UPLOAD_DIR, 'doctor_', $photo, $error);
        if ($newPhoto === false) {
            // error already set
        } else {
            if ($newPhoto !== $photo) {
                $photo = $newPhoto;
            }
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('UPDATE doctors SET full_name = ?, email = ?, phone = ?, address = ?, city = ?, specialization = ?, qualification = ?, experience_years = ?, profile_photo = ?, password = ? WHERE doctor_id = ?');
                $stmt->bind_param('sssssssisssi', $full_name, $email, $phone, $address, $city, $specialization, $qualification, $experience, $photo, $hash, $id);
            } else {
                $stmt = $conn->prepare('UPDATE doctors SET full_name = ?, email = ?, phone = ?, address = ?, city = ?, specialization = ?, qualification = ?, experience_years = ?, profile_photo = ? WHERE doctor_id = ?');
                $stmt->bind_param('sssssssisi', $full_name, $email, $phone, $address, $city, $specialization, $qualification, $experience, $photo, $id);
            }
            if ($stmt->execute()) {
                $stmt->close();
                flash('success', 'Doctor updated successfully.');
                header('Location: doctors.php');
                exit();
            }
            $error = 'Unable to update doctor. Email may already exist.';
            $stmt->close();
        }
    }
}
$__active = 'doctors';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Edit Doctor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit Doctor</h2>
      <p>Update doctor profile details with existing admin styling.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <div class="card">
          <form class="form-grid" method="post" action="edit_doctor.php?id=<?php echo htmlspecialchars($id); ?>" enctype="multipart/form-data">
            <div class="form-field">
              <label for="full_name">Name</label>
              <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? $doctor['full_name']); ?>" required>
            </div>
            <div class="form-field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $doctor['email']); ?>" required>
            </div>
            <div class="form-field">
              <label for="phone">Phone</label>
              <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? $doctor['phone']); ?>" required>
            </div>
            <div class="form-field">
              <label for="address">Address</label>
              <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($_POST['address'] ?? $doctor['address']); ?>" required>
            </div>
            <div class="form-field">
              <label for="city">City</label>
              <select id="city" name="city" required>
                <option value="">Select a city</option>
                <?php foreach ($cities as $item): ?>
                  <option value="<?php echo htmlspecialchars($item['name']); ?>" <?php echo (($_POST['city'] ?? $doctor['city']) === $item['name']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($item['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-field">
              <label for="specialization">Specialization</label>
              <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($_POST['specialization'] ?? $doctor['specialization']); ?>" required>
            </div>
            <div class="form-field">
              <label for="qualification">Qualification</label>
              <input type="text" id="qualification" name="qualification" value="<?php echo htmlspecialchars($_POST['qualification'] ?? $doctor['qualification']); ?>">
            </div>
            <div class="form-field">
              <label for="experience_years">Experience (years)</label>
              <input type="number" id="experience_years" name="experience_years" value="<?php echo htmlspecialchars($_POST['experience_years'] ?? $doctor['experience_years']); ?>" min="0">
            </div>
            <div class="form-field">
              <label>Existing image</label>
              <?php if (!empty($doctor['profile_photo']) && file_exists(DOCTOR_UPLOAD_DIR . $doctor['profile_photo'])): ?>
                <img src="../<?php echo htmlspecialchars(DOCTOR_UPLOAD_URL . $doctor['profile_photo']); ?>" alt="Doctor photo" style="max-width:120px;border-radius:12px;display:block;">
              <?php else: ?>
                <span style="color:var(--text-muted);">No image uploaded yet.</span>
              <?php endif; ?>
            </div>
            <div class="form-field">
              <label for="profile_image">Profile Image</label>
              <input type="file" id="profile_image" name="profile_image" accept="image/*">
            </div>
            <div class="form-field full-width">
              <label for="password">Password <small>(optional)</small></label>
              <input type="password" id="password" name="password">
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Update Doctor</button>
              <a class="btn btn-secondary" href="doctors.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
