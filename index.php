<?php
// if (session_status() === PHP_SESSION_NONE) { session_start(); }
session_start();
require_once __DIR__ . '/config/database.php';

$conn = get_db_connection();
$featured_result = @$conn->query("SELECT doctor_id, full_name, specialization, gender, city, experience_years, bio, profile_photo, qualification, phone, email, fee
    FROM doctors ORDER BY experience_years DESC, doctor_id ASC LIMIT 3");
$featuredDoctors = $featured_result ? $featured_result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

function home_doctor_image($doctor) {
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
    return $gender === 'Female' ? "images/doctor_female_{$idx}.jpg" : "images/doctor_male_{$idx}.jpg";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Home</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container">
    <section class="hero">
      <div class="hero-grid animated-fade">
        <div class="hero-copy">
          <p class="span-pill">Find the Right Doctor, Right Now</p>
          <h1>Instant access to specialists, trusted care, and fast medical guidance.</h1>
          <p>Choose your city and specialty, then book appointments with trusted doctors across Pakistan.</p>
          <div class="cta-group">
            <a href="doctors.php" class="btn">Search Doctors</a>
            <a href="diseases.php" class="btn-secondary">View Health Guide</a>
          </div>
        </div>

        <div class="hero-media animated-fade">
          <img src="https://media.istockphoto.com/id/1319031310/photo/doctor-writing-a-medical-prescription.jpg?s=612x612&w=0&k=20&c=DWZGM8lBb5Bun7cbxhKT1ruVxRC_itvFzA9jxgoA0N8=" alt="Healthcare consultation" />
          <div class="media-tag">Professional care in top cities</div>
        </div>
      </div>

      <!-- <form class="hero-panel hero-search animated-fade" action="doctors.php" method="get">
        <select name="city" aria-label="Location">
          <option value="">All Cities</option>
          <option value="Karachi">Karachi</option>
          <option value="Lahore">Lahore</option>
          <option value="Islamabad">Islamabad</option>
          <option value="Multan">Multan</option>
          <option value="Rawalpindi">Rawalpindi</option>
          <option value="Peshawar">Peshawar</option>
          <option value="Faisalabad">Faisalabad</option>
          <option value="Quetta">Quetta</option>
        </select>
        <select name="specialty" aria-label="Specialist">
          <option value="">All Specialties</option>
          <option value="Cardiology">Cardiology</option>
          <option value="Dermatology">Dermatology</option>
          <option value="Gynecology">Gynecology</option>
          <option value="Pediatrics">Pediatrics</option>
          <option value="Neurology">Neurology</option>
          <option value="Orthopedics">Orthopedics</option>
          <option value="ENT">ENT</option>
          <option value="General Physician">General Physician</option>
        </select>
        <button type="submit" class="btn">Search</button>
      </form>
    </section> -->

    <section class="section">
      <div class="section-title">
        <h2>Latest Medical News & Inventions</h2>
        <p>Stay updated with the newest breakthroughs and health discoveries.</p>
      </div>
      <div class="slider-track" id="newsSlider">
        <article class="card slider-card">
          <span class="span-pill">Innovation</span>
          <h3>AI-assisted diagnostics improve accuracy</h3>
          <p>New tools help doctors detect conditions faster and personalize care plans.</p>
        </article>
        <article class="card slider-card">
          <span class="span-pill">Research</span>
          <h3>Cardiac recovery with modern devices</h3>
          <p>Advances in cardiac care are helping patients return to life sooner.</p>
        </article>
        <article class="card slider-card">
          <span class="span-pill">Wellness</span>
          <h3>Nutrition science boosts immunity</h3>
          <p>Daily habits can strengthen your immune system and improve long-term health.</p>
        </article>
      </div>
    </section>

    <section class="section">
      <div class="section-title">
        <h2>Featured Specialists</h2>
        <p>Top-rated doctors available for appointments in your city.</p>
      </div>
      <div class="grid section-cards">
        <?php if (empty($featuredDoctors)): ?>
          <div class="card"><p>No doctors have registered yet. Check back soon!</p></div>
        <?php else: ?>
          <?php foreach ($featuredDoctors as $fd): ?>
            <article class="card doctor-card">
              <div class="card-image" style="background-image:url('<?php echo htmlspecialchars(home_doctor_image($fd)); ?>');"></div>
              <div class="doctor-card-body">
                <h3><?php echo htmlspecialchars($fd['full_name']); ?></h3>
                <div class="doctor-meta">
                  <span><?php echo htmlspecialchars($fd['specialization']); ?></span>
                  <span><?php echo htmlspecialchars($fd['city']); ?></span>
                </div>
                <p><strong>Experience:</strong> <?php echo (int)$fd['experience_years']; ?> years</p>
                <?php if (!empty($fd['qualification'])): ?>
                  <p><strong>Qualification:</strong> <?php echo htmlspecialchars($fd['qualification']); ?></p>
                <?php endif; ?>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($fd['phone']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($fd['email']); ?></p>
                <?php if (!empty($fd['fee'])): ?>
                  <p><strong>Fee:</strong> PKR <?php echo htmlspecialchars($fd['fee']); ?></p>
                <?php endif; ?>
                <div class="doctor-card-actions">
                  <a class="btn-secondary" href="doctor-profile.php?id=<?php echo (int)$fd['doctor_id']; ?>">View Profile</a>
                  <a class="btn" href="<?php echo !empty($_SESSION['patient_id']) ? 'appointment-booking.php?doctor_id=' . (int)$fd['doctor_id'] : 'login.php'; ?>">Book Appointment</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <section class="section">
      <div class="section-title">
        <h2>How It Works</h2>
        <p>A fast, three-step process to find care and book appointments.</p>
      </div>
      <div class="features">
        <div class="card feature-card">
          <div class="feature-icon">1</div>
          <h3>Search Doctor</h3>
          <p>Select your city and specialist in the hero quick search bar.</p>
        </div>
        <div class="card feature-card">
          <div class="feature-icon">2</div>
          <h3>Book Appointment</h3>
          <p>Choose a convenient time and confirm your appointment instantly.</p>
        </div>
        <div class="card feature-card">
          <div class="feature-icon">3</div>
          <h3>Get Cured</h3>
          <p>Visit the clinic, follow treatment, and stay in touch with your doctor.</p>
        </div>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>

  <script src="scripts.js"></script>
</body>
</html>
