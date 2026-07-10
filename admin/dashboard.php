<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();

$totalDoctors = 0;
$totalCities = 0;
$totalPatients = 0;
$totalAppointments = 0;

$stmt = $conn->prepare('SELECT COUNT(*) FROM doctors');
$stmt->execute();
$stmt->bind_result($totalDoctors);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare('SELECT COUNT(*) FROM patients');
$stmt->execute();
$stmt->bind_result($totalPatients);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare('SELECT COUNT(*) FROM cities');
$stmt->execute();
$stmt->bind_result($totalCities);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare('SELECT COUNT(*) FROM appointments');
$stmt->execute();
$stmt->bind_result($totalAppointments);
$stmt->fetch();
$stmt->close();

$__active = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title">
      <h2>Admin Dashboard</h2>
      <p>Monitor doctors, patients, cities and appointments from one place.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>

      <section>
        <div class="dashboard-grid">
          <div class="stat">
            <div class="ico"><i class="fa-solid fa-user-doctor"></i></div>
            <strong><?php echo htmlspecialchars($totalDoctors); ?></strong>
            <div class="lbl">Total Doctors</div>
          </div>
          <div class="stat">
            <div class="ico"><i class="fa-solid fa-user-injured"></i></div>
            <strong><?php echo htmlspecialchars($totalPatients); ?></strong>
            <div class="lbl">Total Patients</div>
          </div>
          <div class="stat">
            <div class="ico"><i class="fa-solid fa-city"></i></div>
            <strong><?php echo htmlspecialchars($totalCities); ?></strong>
            <div class="lbl">Total Cities</div>
          </div>
          <div class="stat">
            <div class="ico"><i class="fa-solid fa-calendar-check"></i></div>
            <strong><?php echo htmlspecialchars($totalAppointments); ?></strong>
            <div class="lbl">Total Appointments</div>
          </div>
        </div>

        <div class="card">
          <h3>Quick links</h3>
          <div style="display:grid; gap:0.75rem;">
            <a class="btn" href="appointments.php">Manage Appointments</a>
            <a class="btn" href="doctors.php">Manage Doctors</a>
            <a class="btn" href="cities.php">Manage Cities</a>
            <!-- Site Settings removed -->
          </div>
        </div>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
