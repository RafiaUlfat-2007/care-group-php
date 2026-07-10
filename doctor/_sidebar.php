<?php
// Expects $doctor (assoc array) and $__active (one of: overview, profile, availability, appointments)
// to be set by the including page before this file is required.
$__doc_name  = $doctor['full_name'] ?? 'Doctor';
$__doc_spec  = $doctor['specialization'] ?? '';
$__doc_city  = $doctor['city'] ?? '';
$__doc_photo = doctor_photo_url($doctor ?? []);
?>
<aside class="sidebar card">
  <div style="text-align:center;">
    <img src="<?php echo e($__doc_photo); ?>" alt="Profile" style="width:120px;height:120px;border-radius:12px;object-fit:cover;" />
    <h4 style="margin-top:0.6rem;"><?php echo e($__doc_name); ?></h4>
    <div class="doctor-meta"><span><?php echo e($__doc_spec ?: 'Specialization not set'); ?></span><span><?php echo e($__doc_city); ?></span></div>
  </div>

  <hr style="border-color:rgba(255,255,255,0.04);" />

  <nav style="display:flex; flex-direction:column; gap:0.5rem;">
    <a class="tab <?php echo ($__active ?? '')==='overview'     ? 'active' : ''; ?>" href="dashboard.php">Overview</a>
    <a class="tab <?php echo ($__active ?? '')==='appointments' ? 'active' : ''; ?>" href="appointments.php">Appointments</a>
    <a class="tab <?php echo ($__active ?? '')==='availability' ? 'active' : ''; ?>" href="availability.php">Availability</a>
    <a class="tab <?php echo ($__active ?? '')==='profile'      ? 'active' : ''; ?>" href="profile.php">Profile</a>
  </nav>
</aside>
