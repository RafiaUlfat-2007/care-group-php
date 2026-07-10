<?php
require_once __DIR__ . '/config.php';
require_doctor_login();

$conn = get_db_connection();
$doctorId = (int)$_SESSION['doctor_id'];

$doctor = current_doctor($conn);
if (!$doctor) { header('Location: login.php'); exit(); }

$stats_query = "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN status IN ('Accepted','Confirmed') THEN 1 ELSE 0 END) AS upcoming,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed
FROM appointments WHERE doctor_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param('i', $doctorId);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

$recent_query = "SELECT appointment_id, patient_name, appointment_date, appointment_time, status
    FROM appointments WHERE doctor_id = ? ORDER BY appointment_date DESC, appointment_time DESC LIMIT 6";
$stmt = $conn->prepare($recent_query);
$stmt->bind_param('i', $doctorId);
$stmt->execute();
$recent = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$schedule_count_stmt = $conn->prepare('SELECT COUNT(*) AS c FROM doctor_schedules WHERE doctor_id = ?');
$schedule_count_stmt->bind_param('i', $doctorId);
$schedule_count_stmt->execute();
$scheduleCount = (int)($schedule_count_stmt->get_result()->fetch_assoc()['c'] ?? 0);
$schedule_count_stmt->close();

$doctorName = trim($_SESSION['doctor_name'] ?? $doctor['full_name'] ?? 'Doctor');
$doctorName = preg_replace('/^dr\.?\s*/i', '', $doctorName);

$conn->close();

$__active = 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Group | Doctor Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title">
      <h2>Doctor Dashboard</h2>
      <p>Welcome back — manage your profile, availability and appointments.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>

      <section>
        <div class="card" style="margin-bottom:1rem;">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
            <div>
              <h3 style="margin:0">Welcome Back Dr. <?php echo e($doctorName); ?></h3>
              <p style="margin:0; color:var(--text-muted);">Here's a quick overview of your practice.</p>
            </div>
            <div style="display:flex; gap:0.5rem;">
              <a href="availability.php" class="btn-secondary">Manage Availability</a>
              <a href="appointments.php" class="btn">View Appointments</a>
            </div>
          </div>
        </div>

        <?php if ($scheduleCount === 0): ?>
          <div class="alert alert-danger" style="margin-bottom:1rem;">
            You haven't set any availability yet — patients can't book you until you <a href="availability.php" style="text-decoration:underline;">add your weekly time slots</a>.
          </div>
        <?php endif; ?>

        <div class="stats">
          <div class="stat"><strong><?php echo (int)($stats['total'] ?? 0); ?></strong><div>Total Appointments</div></div>
          <div class="stat"><strong><?php echo (int)($stats['pending'] ?? 0); ?></strong><div>Pending Requests</div></div>
          <div class="stat"><strong><?php echo (int)($stats['upcoming'] ?? 0); ?></strong><div>Upcoming</div></div>
          <div class="stat"><strong><?php echo (int)($stats['completed'] ?? 0); ?></strong><div>Completed</div></div>
        </div>

        <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
          <a href="appointments.php" class="btn">Review Pending Requests</a>
          <a href="availability.php" class="btn-secondary">Edit Time Slots</a>
          <a href="profile.php" class="btn-secondary">Edit Profile</a>
        </div>

        <div class="card" style="margin-top:1.25rem;">
          <h4 style="margin:0 0 0.75rem 0">Recent Appointments</h4>
          <div style="overflow:auto;">
            <table class="table">
              <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
              <tbody>
                <?php if (count($recent) > 0): ?>
                  <?php foreach ($recent as $a): ?>
                    <tr>
                      <td><?php echo e($a['patient_name']); ?></td>
                      <td><?php echo e($a['appointment_date']); ?></td>
                      <td><?php echo e(date('h:i A', strtotime($a['appointment_time']))); ?></td>
                      <td><span class="badge-pill badge-<?php echo strtolower(e($a['status'])); ?>"><?php echo e($a['status']); ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="4" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments yet</td></tr>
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
