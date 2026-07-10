<?php
$__active = $__active ?? '';
?>
<?php
$admin_name = $_SESSION['username'] ?? 'Administrator';
$admin_id   = $_SESSION['admin_id'] ?? '';
?>
<aside class="sidebar card patient-profile-card">
  <div class="profile-summary">
    <div class="profile-avatar" style="background: var(--surface); display:flex; align-items:center; justify-content:center;">
      <i class="fa-solid fa-user-shield" style="font-size:1.5rem; color: var(--text-muted);"></i>
    </div>
    <div class="profile-summary-text">
      <h4><?php echo e($admin_name); ?></h4>
      <?php if ($admin_id): ?><p class="profile-username">Admin ID: #<?php echo e($admin_id); ?></p><?php endif; ?>
      <p class="profile-location">Administrator</p>
    </div>
  </div>

  <hr class="profile-divider" />

  <nav class="sidebar-nav">
    <a class="tab <?php echo $__active==='dashboard' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
    <a class="tab <?php echo $__active==='add_city' ? 'active' : ''; ?>" href="add_city.php">Add City</a>
    <a class="tab <?php echo $__active==='cities' ? 'active' : ''; ?>" href="cities.php">Manage Cities</a>
    <a class="tab <?php echo $__active==='add_doctor' ? 'active' : ''; ?>" href="add_doctor.php">Add Doctor</a>
    <a class="tab <?php echo $__active==='doctors' ? 'active' : ''; ?>" href="doctors.php">Manage Doctors</a>
    <a class="tab <?php echo $__active==='patients' ? 'active' : ''; ?>" href="patients.php">Patient Management</a>
    <a class="tab <?php echo $__active==='appointments' ? 'active' : ''; ?>" href="appointments.php">Appointment Management</a>
    <!-- Settings removed -->
    <a class="tab" href="../logout.php">Logout</a>
  </nav>
</aside>
