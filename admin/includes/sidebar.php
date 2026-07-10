<?php
$active = basename($_SERVER['PHP_SELF']);
$navItems = [
  ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'href' => 'dashboard.php'],
  ['label' => 'Cities', 'icon' => 'fa-city', 'href' => 'cities.php'],
  ['label' => 'Doctors', 'icon' => 'fa-user-doctor', 'href' => 'doctors.php'],
  ['label' => 'Patients', 'icon' => 'fa-user-injured', 'href' => 'patients.php'],
  ['label' => 'Appointments', 'icon' => 'fa-calendar-check', 'href' => 'appointments.php'],
  ['label' => 'Diseases', 'icon' => 'fa-virus', 'href' => 'diseases.php'],
  ['label' => 'Medical News', 'icon' => 'fa-newspaper', 'href' => 'news.php'],
  ['label' => 'Users', 'icon' => 'fa-users', 'href' => 'users.php'],
  // Settings removed
];
?>
<aside class="admin-sidebar">
  <div class="brand">
    <span class="logo-mark"><i class="fa-solid fa-heart-pulse"></i></span>
    <div>
      <h1>CARE Group</h1>
      <div style="font-size:.85rem;color:#94a3b8;">Admin Panel</div>
    </div>
  </div>
  <nav>
    <?php foreach ($navItems as $item): ?>
      <a class="<?php echo $active === $item['href'] ? 'active' : ''; ?>" href="<?php echo $item['href']; ?>">
        <i class="fa-solid <?php echo $item['icon']; ?>"></i>
        <span><?php echo $item['label']; ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-footer">
    <p>CARE Group</p>
    <p>Secure admin control center</p>
  </div>
</aside>