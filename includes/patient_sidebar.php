<?php
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
$__active = $__active ?? '';
$patient_full_name = $patient_full_name ?? 'Patient';
$patient_username  = $patient_username ?? '';
$patient_username  = ltrim($patient_username, '@');
$patient_address   = $patient_address ?? '';
$patient_photo_url = $patient_photo_url ?? 'images/patient_placeholder.jpg';
?>
<aside class="sidebar card patient-profile-card">
  <div style="text-align:center;">
    <img src="<?php echo e($patient_photo_url); ?>" alt="Profile" style="width:120px;height:120px;border-radius:12px;object-fit:cover;" />
    <h4 style="margin-top:0.6rem; margin-bottom:0.2rem;"><?php echo e($patient_full_name); ?></h4>
    <div class="doctor-meta">
      <span>@<?php echo e($patient_username); ?></span>
      <?php if ($patient_address): ?>
        <span><?php echo e($patient_address); ?></span>
      <?php endif; ?>
    </div>
  </div>

  <hr class="profile-divider" />

  <nav class="sidebar-nav">
    <a class="tab <?php echo $__active === 'overview' ? 'active' : ''; ?>" href="patient-dashboard.php">Overview</a>
    <a class="tab <?php echo $__active === 'appointments' ? 'active' : ''; ?>" href="patient-appointments.php">Appointments</a>
    <a class="tab <?php echo $__active === 'book' ? 'active' : ''; ?>" href="appointment-booking.php">Book Appointment</a>
    <a class="tab <?php echo $__active === 'profile' ? 'active' : ''; ?>" href="patient-profile.php">Profile</a>
  </nav>
</aside>
