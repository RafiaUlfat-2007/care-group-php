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
$stmt = $conn->prepare('SELECT * FROM doctors WHERE doctor_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$doctor) {
    flash('error', 'Doctor not found.');
    header('Location: doctors.php');
    exit();
}
$__active = 'doctors';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Doctor Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Doctor Profile</h2>
      <p>View doctor details in the admin theme.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card" style="display:grid; gap:1rem;">
          <div style="display:flex; flex-wrap:wrap; gap:1rem; align-items:center; justify-content:space-between;">
            <div>
              <h3 style="margin:0;"><?php echo htmlspecialchars($doctor['full_name']); ?></h3>
              <p style="margin:0;color:var(--text-muted);"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
            </div>
            <?php if (!empty($doctor['profile_photo']) && file_exists(DOCTOR_UPLOAD_DIR . $doctor['profile_photo'])): ?>
              <img src="../<?php echo htmlspecialchars(DOCTOR_UPLOAD_URL . $doctor['profile_photo']); ?>" alt="Doctor photo" style="width:140px;height:140px;border-radius:18px;object-fit:cover;">
            <?php endif; ?>
          </div>

          <div style="display:grid; gap:1rem;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Email</strong><p><?php echo htmlspecialchars($doctor['email']); ?></p></div>
              <div><strong>Phone</strong><p><?php echo htmlspecialchars($doctor['phone']); ?></p></div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>City</strong><p><?php echo htmlspecialchars($doctor['city']); ?></p></div>
              <div><strong>Experience</strong><p><?php echo htmlspecialchars($doctor['experience_years']); ?> years</p></div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Qualification</strong><p><?php echo htmlspecialchars($doctor['qualification']); ?></p></div>
              <div><strong>Address</strong><p><?php echo htmlspecialchars($doctor['address']); ?></p></div>
            </div>
            <div>
              <strong>Notes</strong>
              <p style="margin:0;color:var(--text-muted);">Use the edit button to update doctor information or change the profile image.</p>
            </div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
              <a class="btn" href="edit_doctor.php?id=<?php echo htmlspecialchars($doctor['doctor_id']); ?>">Edit Doctor</a>
              <a class="btn btn-secondary" href="doctors.php">Back to Doctors</a>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
