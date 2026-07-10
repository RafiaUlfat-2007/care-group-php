<?php
session_start();
require_once __DIR__ . '/config/database.php';

$doctor_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($doctor_id <= 0) {
    header('Location: doctors.php');
    exit();
}

$conn = get_db_connection();
$stmt = @$conn->prepare("SELECT doctor_id, full_name, specialization, gender, email, phone, city,
    experience_years, bio, profile_photo, qualification, license_no, clinic_name, clinic_address, fee
    FROM doctors WHERE doctor_id = ? LIMIT 1");
if (!$stmt) {
    $stmt = $conn->prepare("SELECT doctor_id, full_name, specialization, email, phone, city, experience_years, bio FROM doctors WHERE doctor_id = ? LIMIT 1");
}
$stmt->bind_param('i', $doctor_id);
$stmt->execute();
$doc = $stmt->get_result()->fetch_assoc();
$stmt->close();

$schedStmt = $conn->prepare("SELECT day_of_week, start_time, end_time FROM doctor_schedules
    WHERE doctor_id = ? AND is_active = 1
    ORDER BY FIELD(day_of_week,'Mon','Tue','Wed','Thu','Fri','Sat','Sun'), start_time");
$schedStmt->bind_param('i', $doctor_id);
$schedStmt->execute();
$scheduleRows = $schedStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$schedStmt->close();
$conn->close();

if (!$doc) {
    header('Location: doctors.php');
    exit();
}

$gender = $doc['gender'] ?? '';
if ($gender === '') {
    $lname = strtolower($doc['full_name']);
    $gender = 'Male';
    foreach (['ayesha','sara','hira','nimra','mariam','fatima','aisha','zara','noor','iqra'] as $k) {
        if (strpos($lname,$k)!==false) { $gender='Female'; break; }
    }
}
$img_idx = (int)ceil(((int)$doc['doctor_id']) / 2);
$img_idx = (($img_idx - 1) % 6) + 1;
$img = $gender === 'Female' ? "images/doctor_female_{$img_idx}.jpg" : "images/doctor_male_{$img_idx}.jpg";
if (!empty($doc['profile_photo']) && file_exists(DOCTOR_UPLOAD_DIR . $doc['profile_photo'])) {
    $img = DOCTOR_UPLOAD_URL . $doc['profile_photo'];
}

// Group the doctor's active weekly schedule rows by day for display.
$DAY_ORDER = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
$scheduleByDay = [];
foreach ($scheduleRows as $row) {
    $scheduleByDay[$row['day_of_week']][] = date('h:i A', strtotime($row['start_time'])) . ' - ' . date('h:i A', strtotime($row['end_time']));
}

$bookHref = !empty($_SESSION['patient_id'])
    ? 'appointment-booking.php?doctor_id=' . (int)$doc['doctor_id']
    : 'login.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | <?php echo htmlspecialchars($doc['full_name']); ?></title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title">
      <h2><?php echo htmlspecialchars($doc['full_name']); ?></h2>
      <p><?php echo htmlspecialchars($doc['specialization']); ?> &middot; <?php echo htmlspecialchars($doc['city']); ?></p>
    </div>

    <div class="grid" style="grid-template-columns: 340px 1fr; gap:1.5rem;">
      <aside class="card">
        <div style="border-radius:14px; overflow:hidden; aspect-ratio:1/1; background:#0c0f1c;">
          <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($doc['full_name']); ?>" style="width:100%;height:100%;object-fit:cover;display:block;" />
        </div>
        <h3 style="margin-top:0.8rem;"><?php echo htmlspecialchars($doc['full_name']); ?></h3>
        <div class="doctor-meta">
          <span><?php echo htmlspecialchars($doc['specialization']); ?></span>
          <span><?php echo (int)$doc['experience_years']; ?> yrs</span>
        </div>
        <hr style="border-color:rgba(255,255,255,0.06); margin:1rem 0;" />
        <p><strong>Email:</strong> <?php echo htmlspecialchars($doc['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($doc['phone']); ?></p>
        <p><strong>City:</strong> <?php echo htmlspecialchars($doc['city']); ?></p>
        <?php if (!empty($doc['qualification'])): ?>
          <p><strong>Qualification:</strong> <?php echo htmlspecialchars($doc['qualification']); ?></p>
        <?php endif; ?>
        <?php if (!empty($doc['license_no'])): ?>
          <p><strong>License No:</strong> <?php echo htmlspecialchars($doc['license_no']); ?></p>
        <?php endif; ?>
        <?php if (!empty($doc['clinic_name'])): ?>
          <p><strong>Clinic:</strong> <?php echo htmlspecialchars($doc['clinic_name']); ?></p>
        <?php endif; ?>
        <?php if (!empty($doc['fee'])): ?>
          <p><strong>Consultation Fee:</strong> PKR <?php echo htmlspecialchars($doc['fee']); ?></p>
        <?php endif; ?>
        <a class="btn" href="<?php echo $bookHref; ?>" style="width:100%; text-align:center; margin-top:0.8rem;">Book Appointment</a>
      </aside>

      <section class="card">
        <h4>About <?php echo htmlspecialchars($doc['full_name']); ?></h4>
        <p style="color:var(--text-muted); line-height:1.7;">
          <?php echo nl2br(htmlspecialchars($doc['bio'] ?: 'This doctor has not added a bio yet.')); ?>
        </p>

        <hr style="border-color:rgba(255,255,255,0.06); margin:1.25rem 0;" />

        <h5>Specialization</h5>
        <p><?php echo htmlspecialchars($doc['specialization']); ?> &mdash; <?php echo (int)$doc['experience_years']; ?> years of clinical experience.</p>

        <?php if (!empty($doc['clinic_name']) || !empty($doc['clinic_address'])): ?>
          <h5 style="margin-top:1rem;">Clinic / Hospital</h5>
          <p>
            <?php if (!empty($doc['clinic_name'])): ?><strong><?php echo htmlspecialchars($doc['clinic_name']); ?></strong><br><?php endif; ?>
            <?php echo htmlspecialchars($doc['clinic_address'] ?? ''); ?>
          </p>
        <?php endif; ?>

        <h5 style="margin-top:1rem;">Availability</h5>
        <?php if (empty($scheduleByDay)): ?>
          <p style="color:var(--text-muted);">This doctor hasn't published their availability yet.</p>
        <?php else: ?>
          <div class="availability">
            <?php foreach ($DAY_ORDER as $d): ?>
              <?php if (!empty($scheduleByDay[$d])): ?>
                <div class="day"><span><?php echo htmlspecialchars(care_day_label($d)); ?></span><span><?php echo htmlspecialchars(implode(', ', $scheduleByDay[$d])); ?></span></div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div style="display:flex; gap:0.5rem; margin-top:1.25rem; flex-wrap:wrap;">
          <a class="btn" href="<?php echo $bookHref; ?>">Book Appointment</a>
          <a class="btn-secondary" href="doctors.php">&larr; Back to Doctors</a>
        </div>
      </section>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>
  <script src="scripts.js"></script>
</body>
</html>
