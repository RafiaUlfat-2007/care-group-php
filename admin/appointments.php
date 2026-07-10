<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$appointments = [];
$result = $conn->query('SELECT a.appointment_id, a.patient_name, d.full_name AS doctor_name, a.appointment_date, a.appointment_time, a.status FROM appointments a LEFT JOIN doctors d ON a.doctor_id = d.doctor_id ORDER BY a.appointment_date DESC, a.appointment_time DESC');
if ($result) {
    $appointments = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'appointments';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Appointment Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Appointment Management</h2>
      <p>Approve, cancel, complete, and review appointment details.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($msg = flash('success')): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
        <?php elseif ($msg = flash('error')): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>

        <div class="card">
          <div style="overflow:auto;">
            <table class="table table-theme">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Patient Name</th>
                  <th>Doctor Name</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($appointments) === 0): ?>
                  <tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments available.</td></tr>
                <?php else: ?>
                  <?php foreach ($appointments as $appt): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($appt['appointment_id']); ?></td>
                      <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                      <td><?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                      <td><?php echo htmlspecialchars($appt['appointment_date']); ?></td>
                      <td><?php echo htmlspecialchars(date('h:i A', strtotime($appt['appointment_time']))); ?></td>
                      <td><span class="badge-pill badge-<?php echo strtolower(htmlspecialchars($appt['status'])); ?>"><?php echo htmlspecialchars($appt['status']); ?></span></td>
                      <td>
                        <a class="btn btn-sm btn-compact btn-secondary" href="appointment_view.php?id=<?php echo htmlspecialchars($appt['appointment_id']); ?>">View</a>
                        <?php if ($appt['status'] === 'Pending' || $appt['status'] === 'Confirmed'): ?>
                          <a class="btn btn-sm btn-compact" href="appointment_status.php?id=<?php echo htmlspecialchars($appt['appointment_id']); ?>&action=complete">Complete</a>
                        <?php endif; ?>
                        <?php if ($appt['status'] !== 'Cancelled' && $appt['status'] !== 'Completed' && $appt['status'] !== 'Rejected'): ?>
                          <a class="btn btn-sm btn-compact btn-secondary" href="appointment_status.php?id=<?php echo htmlspecialchars($appt['appointment_id']); ?>&action=cancel">Cancel</a>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
