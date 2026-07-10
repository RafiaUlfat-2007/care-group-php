<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    flash('error', 'Invalid appointment selected.');
    header('Location: appointments.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT a.*, d.full_name AS doctor_name, d.specialization FROM appointments a LEFT JOIN doctors d ON a.doctor_id = d.doctor_id WHERE a.appointment_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$appointment) {
    flash('error', 'Appointment not found.');
    header('Location: appointments.php');
    exit();
}
$__active = 'appointments';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | View Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Appointment Details</h2>
      <p>Review appointment information and update status if necessary.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card">
          <div style="display:grid; gap:1rem;">
            <h3 style="margin:0;">Appointment #<?php echo htmlspecialchars($appointment['appointment_id']); ?></h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Patient Name</strong><p><?php echo htmlspecialchars($appointment['patient_name']); ?></p></div>
              <div><strong>Contact</strong><p><?php echo htmlspecialchars($appointment['patient_contact'] ?? 'N/A'); ?></p></div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Doctor</strong><p><?php echo htmlspecialchars($appointment['doctor_name']); ?></p></div>
              <div><strong>Specialization</strong><p><?php echo htmlspecialchars($appointment['specialization']); ?></p></div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div><strong>Date</strong><p><?php echo htmlspecialchars($appointment['appointment_date']); ?></p></div>
              <div><strong>Time</strong><p><?php echo htmlspecialchars(date('h:i A', strtotime($appointment['appointment_time']))); ?></p></div>
            </div>
            <div><strong>Status</strong><p><span class="badge-pill badge-<?php echo strtolower(htmlspecialchars($appointment['status'])); ?>"><?php echo htmlspecialchars($appointment['status']); ?></span></p></div>
            <div><strong>Reason</strong><p><?php echo htmlspecialchars($appointment['reason_for_visit'] ?? 'No reason provided'); ?></p></div>
            <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
              <a class="btn" href="appointments.php">Back to Appointments</a>
              <?php if ($appointment['status'] !== 'Completed'): ?>
                <a class="btn btn-secondary" href="appointment_status.php?id=<?php echo htmlspecialchars($appointment['appointment_id']); ?>&action=complete">Mark Complete</a>
              <?php endif; ?>
              <?php if ($appointment['status'] !== 'Cancelled' && $appointment['status'] !== 'Rejected'): ?>
                <a class="btn btn-secondary" href="appointment_status.php?id=<?php echo htmlspecialchars($appointment['appointment_id']); ?>&action=cancel">Cancel</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
