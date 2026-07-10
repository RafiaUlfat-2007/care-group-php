<?php
session_start();
require_once __DIR__ . '/config/database.php';

$conn = get_db_connection();

// Try selecting with gender; fall back if column missing on older DBs.
$doctors_result = @$conn->query("SELECT doctor_id, full_name, specialization, gender, email, phone, city, experience_years, bio, profile_photo, qualification, fee FROM doctors ORDER BY full_name");
if (!$doctors_result) {
    $doctors_result = $conn->query("SELECT doctor_id, full_name, specialization, email, phone, city, experience_years, bio FROM doctors ORDER BY full_name");
}
$doctors = $doctors_result ? $doctors_result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

// Stable, varied image per doctor based on gender + doctor_id.
// 6 male and 6 female portraits are kept in the images folder — pick
// deterministically so the same doctor always shows the same photo,
// unless the doctor has uploaded their own profile photo.
function doctor_image_url($doctor) {
    if (!empty($doctor['profile_photo']) && file_exists(DOCTOR_UPLOAD_DIR . $doctor['profile_photo'])) {
        return DOCTOR_UPLOAD_URL . $doctor['profile_photo'];
    }
    $gender = $doctor['gender'] ?? '';
    if ($gender === '') {
        $name = strtolower($doctor['full_name'] ?? '');
        $female_keys = ['ayesha','sara','hira','nimra','mariam','fatima','aisha','zara','noor','iqra','sana','rabia','maryam','amna'];
        $gender = 'Male';
        foreach ($female_keys as $k) { if (strpos($name, $k) !== false) { $gender = 'Female'; break; } }
    }
    $id = (int)($doctor['doctor_id'] ?? 0);
    $idx = $id > 0 ? (int)ceil($id / 2) : 1;
    $idx = (($idx - 1) % 6) + 1;
    if ($gender === 'Female') {
        return "images/doctor_female_{$idx}.jpg";
    }
    return "images/doctor_male_{$idx}.jpg";
}

// Unique cities & specialties for filters
$cities = array_unique(array_filter(array_column($doctors, 'city')));
$specs  = array_unique(array_filter(array_column($doctors, 'specialization')));
sort($cities); sort($specs);

// Pre-select from URL (?city=&specialty=) coming from the home page hero search
$preCity = isset($_GET['city']) ? trim((string)$_GET['city']) : '';
$preSpec = isset($_GET['specialty']) ? trim((string)$_GET['specialty']) : '';
function _ci_eq($a, $b) { return strcasecmp(trim((string)$a), trim((string)$b)) === 0; }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Doctor Directory</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container">
    <section class="section">
      <div class="section-title">
        <h2>Find a Doctor</h2>
        <p>Browse our verified specialists and book your appointment instantly.</p>
      </div>
      <div class="layout-two-col">
        <aside class="sidebar card filter-card">
          <div class="filter-card-header">
            <h3>Filter Doctors</h3>
            <p>Narrow down by city or specialty.</p>
          </div>
          <div class="form-field">
            <label for="filterLocation">City / Location</label>
            <select id="filterLocation">
              <option value="all"<?php echo $preCity==='' ? ' selected' : ''; ?>>All Cities</option>
              <?php foreach ($cities as $c): ?>
                <option value="<?php echo htmlspecialchars($c); ?>"<?php echo _ci_eq($c, $preCity) ? ' selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="filterSpeciality">Specialization</label>
            <select id="filterSpeciality">
              <option value="all"<?php echo $preSpec==='' ? ' selected' : ''; ?>>All Specialties</option>
              <?php foreach ($specs as $sp): ?>
                <option value="<?php echo htmlspecialchars($sp); ?>"<?php echo _ci_eq($sp, $preSpec) ? ' selected' : ''; ?>><?php echo htmlspecialchars($sp); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button id="doctorFilterReset" class="btn-secondary" type="button">Reset Filters</button>
        </aside>
        <section class="doctor-list">
          <div class="doctor-toolbar">
            <input id="doctorSearch" class="search-input" type="search" placeholder="Search doctor by name or specialty" />
          </div>

          <?php if (empty($doctors)): ?>
            <div class="card"><p>No doctors found in the database yet.</p></div>
          <?php else: ?>
          <div class="grid section-cards" id="doctorCards">
            <?php foreach ($doctors as $doc): ?>
              <article class="card doctor-card"
                       data-city="<?php echo htmlspecialchars($doc['city']); ?>"
                       data-specialty="<?php echo htmlspecialchars($doc['specialization']); ?>">
                <div class="card-image" style="background-image:url('<?php echo htmlspecialchars(doctor_image_url($doc)); ?>');"></div>
                <div class="doctor-card-body">
                  <h3><?php echo htmlspecialchars($doc['full_name']); ?></h3>
                  <div class="doctor-meta">
                    <span><?php echo htmlspecialchars($doc['specialization']); ?></span>
                    <span><?php echo htmlspecialchars($doc['city']); ?></span>
                  </div>
                  <p><strong>Experience:</strong> <?php echo (int)$doc['experience_years']; ?> years</p>
                  <?php if (!empty($doc['qualification'])): ?>
                    <p><strong>Qualification:</strong> <?php echo htmlspecialchars($doc['qualification']); ?></p>
                  <?php endif; ?>
                  <p><strong>Phone:</strong> <?php echo htmlspecialchars($doc['phone']); ?></p>
                  <p><strong>Email:</strong> <?php echo htmlspecialchars($doc['email']); ?></p>
                  <?php if (!empty($doc['fee'])): ?>
                    <p><strong>Fee:</strong> PKR <?php echo htmlspecialchars($doc['fee']); ?></p>
                  <?php endif; ?>
                  <div class="doctor-card-actions">
                    <a class="btn-secondary" href="doctor-profile.php?id=<?php echo (int)$doc['doctor_id']; ?>">View Profile</a>
                    <a class="btn" href="<?php echo !empty($_SESSION['patient_id']) ? 'appointment-booking.php?doctor_id=' . (int)$doc['doctor_id'] : 'login.php'; ?>">Book Appointment</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
          <div id="doctorEmptyState" class="card empty-state" style="display:none;">
            <div class="empty-state-icon" aria-hidden="true"><span>🔎</span></div>
            <h3 id="doctorEmptyTitle">No doctors match your filters</h3>
            <p id="doctorEmptyMessage">Try adjusting your city or specialty selection.</p>
            <button type="button" class="btn-secondary" onclick="document.getElementById('doctorFilterReset').click();">Reset Filters</button>
          </div>
          <?php endif; ?>
        </section>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>

  <script src="scripts.js"></script>
</body>
</html>
