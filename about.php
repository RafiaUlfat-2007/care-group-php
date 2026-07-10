<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config/database.php';

$conn = get_db_connection();
$doctors_result = @$conn->query("SELECT doctor_id, full_name, specialization, gender, city, experience_years, bio, profile_photo
    FROM doctors ORDER BY experience_years DESC, doctor_id ASC LIMIT 3");
$doctors = $doctors_result ? $doctors_result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

function about_doctor_image($doctor) {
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
  <title>CARE Group | About Us</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<main class="container">

  <!-- Hero -->
  <section class="section animated-fade">
    <div class="about-hero">
      <div>
        <p class="span-pill">About CARE Group</p>
        <h1 style="margin:0.5rem 0 1rem;">Pakistan's Most Trusted Medical Services Platform</h1>
        <p style="color:var(--text-muted);line-height:1.75;margin-bottom:1.25rem;">
          CARE Group was founded with a single mission: to make quality healthcare accessible to every individual
          across Pakistan. We connect patients with verified specialist doctors in their city — making appointments
          faster, simpler, and more reliable than ever before.
        </p>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
          <a href="doctors.php" class="btn"><i class="fa-solid fa-magnifying-glass"></i> Find a Doctor</a>
          <a href="contact.php" class="btn-secondary">Contact Us</a>
        </div>
      </div>
      <img
        src="https://img.freepik.com/free-photo/medium-shot-scientists-posing-together_23-2148969982.jpg?semt=ais_hybrid&w=740&q=80"
        alt="CARE Group Medical Services"
      />
    </div>

    <!-- Stats -->
    <div class="about-stat-grid">
      <div class="about-stat-card">
        <strong>500+</strong>
        <span>Verified Doctors</span>
      </div>
      <div class="about-stat-card">
        <strong>20+</strong>
        <span>Cities Covered</span>
      </div>
      <div class="about-stat-card">
        <strong>50,000+</strong>
        <span>Appointments Booked</span>
      </div>
      <div class="about-stat-card">
        <strong>15+</strong>
        <span>Specializations</span>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="section">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
      <div class="card" style="padding:1.75rem;">
        <div style="width:48px;height:48px;border-radius:14px;background:var(--primary-50);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:1.35rem;margin-bottom:1rem;">
          <i class="fa-solid fa-bullseye"></i>
        </div>
        <h3 style="margin:0 0 0.6rem;">Our Mission</h3>
        <p style="color:var(--text-muted);line-height:1.7;margin:0;">
          To bridge the gap between patients and quality healthcare by providing a reliable online platform
          where individuals can search for specialist doctors, book appointments, and access health information —
          all from the comfort of their homes.
        </p>
      </div>
      <div class="card" style="padding:1.75rem;">
        <div style="width:48px;height:48px;border-radius:14px;background:var(--primary-50);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:1.35rem;margin-bottom:1rem;">
          <i class="fa-solid fa-eye"></i>
        </div>
        <h3 style="margin:0 0 0.6rem;">Our Vision</h3>
        <p style="color:var(--text-muted);line-height:1.7;margin:0;">
          To become the leading digital healthcare platform in Pakistan, empowering both patients and doctors
          with the tools they need to deliver and receive the best possible medical care — regardless of location.
        </p>
      </div>
    </div>
  </section>

  <!-- Core Values -->
  <section class="section">
    <div class="section-title">
      <h2>Our Core Values</h2>
      <p>The principles that guide every decision we make at CARE Group.</p>
    </div>
    <div class="card" style="padding:1.75rem;">
      <div class="value-list">
        <div class="value-item">
          <div class="value-icon"><i class="fa-solid fa-shield-heart"></i></div>
          <div>
            <strong>Patient Safety First</strong>
            <p style="margin:0.2rem 0 0;font-size:0.88rem;color:var(--text-muted);">Every doctor on our platform is verified and credentialed to ensure patient safety.</p>
          </div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fa-solid fa-handshake"></i></div>
          <div>
            <strong>Trust & Transparency</strong>
            <p style="margin:0.2rem 0 0;font-size:0.88rem;color:var(--text-muted);">We maintain full transparency in doctor listings, fees, and appointment processes.</p>
          </div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fa-solid fa-bolt"></i></div>
          <div>
            <strong>Speed & Accessibility</strong>
            <p style="margin:0.2rem 0 0;font-size:0.88rem;color:var(--text-muted);">Book appointments in minutes — no queues, no waiting, anytime from anywhere.</p>
          </div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fa-solid fa-stethoscope"></i></div>
          <div>
            <strong>Quality Healthcare</strong>
            <p style="margin:0.2rem 0 0;font-size:0.88rem;color:var(--text-muted);">We only list qualified, experienced doctors across all specializations.</p>
          </div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fa-solid fa-lock"></i></div>
          <div>
            <strong>Data Privacy</strong>
            <p style="margin:0.2rem 0 0;font-size:0.88rem;color:var(--text-muted);">Your medical and personal information is secured and never shared without consent.</p>
          </div>
        </div>
        <div class="value-item">
          <div class="value-icon"><i class="fa-solid fa-users"></i></div>
          <div>
            <strong>Community Focus</strong>
            <p style="margin:0.2rem 0 0;font-size:0.88rem;color:var(--text-muted);">We are committed to serving all cities and communities across Pakistan equally.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section class="section">
    <div class="section-title">
      <h2>How CARE Group Works</h2>
      <p>Simple steps from search to appointment in minutes.</p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;">
      <?php
      $steps = [
        ['fa-user-plus','Register','Create a free patient account with your name, email, and contact details.'],
        ['fa-magnifying-glass','Search Doctor','Filter specialists by city and specialization to find the right doctor.'],
        ['fa-calendar-check','Book Appointment','Select an available slot and confirm your online appointment instantly.'],
        ['fa-hospital-user','Visit &amp; Recover','Attend your appointment and get the care you deserve.'],
      ];
      foreach ($steps as $i => $s): ?>
        <div class="card" style="text-align:center;padding:1.5rem 1rem;">
          <div style="width:52px;height:52px;border-radius:50%;background:var(--primary);color:#fff;font-size:1.3rem;display:flex;align-items:center;justify-content:center;margin:0 auto 0.9rem;">
            <i class="fa-solid <?php echo $s[0]; ?>"></i>
          </div>
          <div style="font-size:0.75rem;font-weight:700;color:var(--primary);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:0.3rem;">Step <?php echo $i+1; ?></div>
          <h4 style="margin:0 0 0.5rem;"><?php echo $s[1]; ?></h4>
          <p style="font-size:0.88rem;color:var(--text-muted);margin:0;"><?php echo $s[2]; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Leadership / Team -->
  <section class="section">
    <div class="section-title">
      <h2>Our Leadership</h2>
      <p>Experienced professionals committed to transforming healthcare in Pakistan.</p>
    </div>
    <div class="team-grid">
      <?php foreach ($doctors as $doctor): ?>
      <div class="card team-card">
        <img src="<?php echo about_doctor_image($doctor); ?>" alt="<?php echo htmlspecialchars($doctor['full_name']); ?>" />
        <h4><?php echo htmlspecialchars($doctor['full_name']); ?></h4>
        <p><?php echo htmlspecialchars($doctor['specialization']); ?></p>
        <p style="margin-top:0.5rem;font-size:0.82rem;color:var(--text-muted);"><?php echo htmlspecialchars($doctor['experience_years']); ?> years experience in <?php echo htmlspecialchars($doctor['city']); ?> • <?php echo htmlspecialchars($doctor['specialization']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- CTA -->
  <section class="section">
    <div class="card" style="text-align:center;padding:2.5rem 1.5rem;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark,#1d4ed8) 100%);color:#fff;border:none;">
      <h2 style="color:#fff;margin:0 0 0.6rem;">Ready to get started?</h2>
      <p style="color:rgba(255,255,255,0.8);margin:0 0 1.5rem;">Create your free patient account and book an appointment with a specialist today.</p>
      <div style="display:flex;gap:0.75rem;justify-content:center;flex-wrap:wrap;">
        <a href="register.php" style="background:#fff;color:var(--primary);padding:0.65rem 1.5rem;border-radius:10px;font-weight:700;text-decoration:none;">Register Free</a>
        <a href="doctors.php" style="background:rgba(255,255,255,0.15);color:#fff;padding:0.65rem 1.5rem;border-radius:10px;font-weight:600;text-decoration:none;border:1px solid rgba(255,255,255,0.3);">Browse Doctors</a>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
<script src="scripts.js"></script>
</body>
</html>
