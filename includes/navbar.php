<?php if (session_status() === PHP_SESSION_NONE) { session_start(); }
$__current_page = basename($_SERVER['PHP_SELF']);
$__in_doctor    = strpos($_SERVER['PHP_SELF'], '/doctor/') !== false;
$__in_admin     = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$__base         = ($__in_doctor || $__in_admin) ? '../' : '';
$__has_patient  = !empty($_SESSION['patient_id']);
$__has_doctor   = !empty($_SESSION['doctor_id']);
$__has_admin    = !empty($_SESSION['admin_id']);
$__display_name = $_SESSION['username']
               ?? $_SESSION['doctor_name']
               ?? '';
$__display_name = ltrim($__display_name, '@');
if (!function_exists('e')) { function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
?>
<!-- Font Awesome + Inter font -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<header class="header">
  <div class="container navbar">
    <a href="<?php echo $__base; ?>index.php" class="logo" aria-label="CARE Group home">
      <span class="logo-mark"><i class="fa-solid fa-heart-pulse"></i></span>
      <span class="logo-text">CARE Group</span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <nav>
      <ul class="nav-links" id="navLinks">
        <li><a href="<?php echo $__base; ?>index.php"    class="<?php echo (!$__in_doctor && $__current_page==='index.php')?'active':''; ?>">Home</a></li>
        <li><a href="<?php echo $__base; ?>about.php"   class="<?php echo (!$__in_doctor && $__current_page==='about.php')?'active':''; ?>">About</a></li>
        <li><a href="<?php echo $__base; ?>diseases.php" class="<?php echo (!$__in_doctor && $__current_page==='diseases.php')?'active':''; ?>">Diseases</a></li>
        <li><a href="<?php echo $__base; ?>doctors.php"  class="<?php echo (!$__in_doctor && $__current_page==='doctors.php')?'active':''; ?>">Doctors</a></li>
        <li><a href="<?php echo $__base; ?>news.php"     class="<?php echo (!$__in_doctor && $__current_page==='news.php')?'active':''; ?>">Medical News</a></li>
        <li><a href="<?php echo $__base; ?>contact.php"  class="<?php echo (!$__in_doctor && $__current_page==='contact.php')?'active':''; ?>">Contact</a></li>

        <?php if ($__has_patient): ?>
          <li>
            <a href="<?php echo $__base; ?>patient-dashboard.php" class="nav-user-chip" title="Patient dashboard">
              <span class="nav-user-avatar"><?php echo e(strtoupper(substr($__display_name, 0, 1))); ?></span>
              <span class="nav-user-text"><small>Patient</small><strong>@<?php echo e($__display_name); ?></strong></span>
            </a>
          </li>
          <li><a href="<?php echo $__base; ?>logout.php" class="nav-logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php elseif ($__has_doctor): ?>
          <li>
            <a href="<?php echo $__base; ?>doctor/dashboard.php" class="nav-user-chip" title="Doctor dashboard">
              <span class="nav-user-avatar"><i class="fa-solid fa-user-doctor"></i></span>
              <span class="nav-user-text"><small>Doctor</small><strong><?php echo e($__display_name ?: 'Dr.'); ?></strong></span>
            </a>
          </li>
          <li><a href="<?php echo $__base; ?>doctor/logout.php" class="nav-logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php elseif ($__has_admin): ?>
          <li>
            <a href="<?php echo $__base; ?>admin/dashboard.php" class="nav-user-chip" title="Admin dashboard">
              <span class="nav-user-avatar"><i class="fa-solid fa-user-shield"></i></span>
              <span class="nav-user-text"><small>Admin</small><strong>@<?php echo e($__display_name); ?></strong></span>
            </a>
          </li>
          <li><a href="<?php echo $__base; ?>logout.php" class="nav-logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php else: ?>
          <li><a href="<?php echo $__base; ?>login.php"    class="<?php echo (!$__in_doctor && $__current_page==='login.php')?'active':''; ?>">Login</a></li>
          <li><a href="<?php echo $__base; ?>register.php" class="btn btn-sm">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function(e) {
      e.stopPropagation();
      navLinks.classList.toggle('active');
      navToggle.setAttribute('aria-expanded', 
        navToggle.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'
      );
    });
    
    const links = navLinks.querySelectorAll('a');
    links.forEach(link => {
      link.addEventListener('click', function() {
        navLinks.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
    
    document.addEventListener('click', function(event) {
      if (!event.target.closest('.navbar')) {
        navLinks.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }
});
</script>
