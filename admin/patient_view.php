<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    flash('error', 'Invalid patient selected.');
    header('Location: patients.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT patient_id, full_name, username, email, phone, address, gender, date_of_birth FROM patients WHERE patient_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$patient) {
    flash('error', 'Patient not found.');
    header('Location: patients.php');
    exit();
}
$__active = 'patients';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Patient Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Patient Details</h2>
      <p>Review the selected patient's information within the admin panel.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card">
          <div style="display:grid; gap:1.5rem;">
            <div>
              <h3 style="margin:0;"><?php echo htmlspecialchars($patient['full_name']); ?></h3>
              <p style="margin:0;color:var(--text-muted);">@<?php echo htmlspecialchars($patient['username']); ?></p>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Email</strong><p><?php echo htmlspecialchars($patient['email']); ?></p></div>
              <div><strong>Phone</strong><p><?php echo htmlspecialchars($patient['phone']); ?></p></div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Address</strong><p><?php echo htmlspecialchars($patient['address']); ?></p></div>
              <div><strong>Gender</strong><p><?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?></p></div>
            </div>
            <div><strong>Date of Birth</strong><p><?php echo htmlspecialchars($patient['date_of_birth'] ?? 'N/A'); ?></p></div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
              <a class="btn" href="edit_patient.php?id=<?php echo htmlspecialchars($patient['patient_id']); ?>">Edit Patient</a>
              <a class="btn btn-secondary" href="patients.php">Back to Patients</a>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
