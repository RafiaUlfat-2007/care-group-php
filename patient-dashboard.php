<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch recent appointments for the current patient
$conn = get_db_connection();
$patient_id = $_SESSION['patient_id'];

$query = "SELECT 
    a.appointment_id,
    d.full_name AS doctor_name,
    d.specialization,
    a.appointment_date,
    a.appointment_time,
    a.status
FROM appointments a
INNER JOIN doctors d ON a.doctor_id = d.doctor_id
WHERE a.patient_id = ?
ORDER BY a.appointment_date DESC
LIMIT 5";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get appointment statistics
$stats_query = "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN status IN ('Confirmed','Accepted') THEN 1 ELSE 0 END) AS upcoming,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled
FROM appointments
WHERE patient_id = ?";

$stmt = $conn->prepare($stats_query);
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch patient profile details
$patient_query = "SELECT full_name, username, address, profile_photo FROM patients WHERE patient_id = ? LIMIT 1";
$stmt = $conn->prepare($patient_query);
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$patient_result = $stmt->get_result();
$patient = $patient_result ? $patient_result->fetch_assoc() : [];
$stmt->close();

$patient_full_name = $patient['full_name'] ?? 'Patient';
$patient_username  = $patient['username']  ?? '';
$patient_address   = $patient['address']   ?? '';
$patient_photo     = $patient['profile_photo'] ?? '';
$patient_photo_url = ($patient_photo && file_exists(PATIENT_UPLOAD_DIR . $patient_photo))
    ? PATIENT_UPLOAD_URL . $patient_photo
    : 'images/patient_placeholder.jpg';

$patient_full_name = $patient['full_name'] ?? 'Patient';
$patient_username = $patient['username'] ?? '';
$patient_address = $patient['address'] ?? '';
$__active = 'overview';

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Medical Services | Patient Dashboard</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Site styles (keeps site color/typography) -->
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <!-- Header / Navbar (consistent with site) -->
  <?php include 'includes/navbar.php'; ?>

  <!-- Main content -->
  <main class="container section">
    <div class="section-title">
      <h2>Patient Dashboard</h2>
      <p>Welcome back — manage appointments and your profile.</p>
    </div>

    <div class="layout-two-col">
      <?php include 'includes/patient_sidebar.php'; ?>

      <!-- Dashboard main area -->
      <section>
        <!-- Welcome / quick info -->
        <div class="card" style="margin-bottom:1rem;">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem;">
            <div>
              <h3 style="margin:0">Welcome back, <?php echo htmlspecialchars($patient_full_name); ?></h3>
              <p style="margin:0; color:var(--text-muted);">Here's a quick overview of your appointments.</p>
            </div>
            <div style="display:flex; gap:0.5rem;">
              <a href="doctors.php" class="btn">Find Doctor</a>
              <a href="appointment-booking.php" class="btn">Book Appointment</a>
            </div>
          </div>
        </div>

        <!-- Statistics cards -->
        <div class="stats">
          <div class="stat"><strong><?php echo $stats['total'] ?? 0; ?></strong><div>Total Appointments</div></div>
          <div class="stat"><strong><?php echo $stats['upcoming'] ?? 0; ?></strong><div>Upcoming</div></div>
          <div class="stat"><strong><?php echo $stats['completed'] ?? 0; ?></strong><div>Completed</div></div>
          <div class="stat"><strong><?php echo $stats['cancelled'] ?? 0; ?></strong><div>Cancelled</div></div>
        </div>

        <!-- Quick actions -->
        <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
          <a href="patient-appointments.php" class="btn">View Appointments</a>
          <a href="appointment-booking.php" class="btn">Book Appointment</a>
          <a href="patient-profile.php" class="btn">Edit Profile</a>
        </div>

        <!-- Recent appointments table -->
        <div class="card" style="margin-top:1.25rem;">
          <h4 style="margin:0 0 0.75rem 0">Recent Appointments</h4>
          <div style="overflow:auto;">
            <table class="table">
              <thead>
                <tr><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th></tr>
              </thead>
              <tbody>
                <?php if (count($appointments) > 0): ?>
                  <?php foreach ($appointments as $appointment): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                      <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                      <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                      <td><?php echo htmlspecialchars(date('h:i A', strtotime($appointment['appointment_time']))); ?></td>
                      <td>
                        <span class="badge-pill badge-<?php echo strtolower(htmlspecialchars($appointment['status'])); ?>"><?php echo htmlspecialchars($appointment['status']); ?></span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments found</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </main>

  <!-- Footer -->
  <?php include 'includes/footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
