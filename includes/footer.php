<?php
$__in_doctor = strpos($_SERVER['PHP_SELF'], '/doctor/') !== false;
$__base = $__in_doctor ? '../' : '';
?>
<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-col footer-about">
        <a href="<?php echo $__base; ?>index.php" class="footer-logo">
          <span class="footer-logo-mark"><i class="fa-solid fa-heart-pulse"></i></span>
          <span class="footer-logo-text">CARE Group</span>
        </a>
        <p>Professional healthcare, delivered online. Connect with trusted doctors, book appointments and stay informed — all in one place.</p>
        <div class="footer-social">
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="<?php echo $__base; ?>index.php">Home</a></li>
          <li><a href="<?php echo $__base; ?>about.php">About Us</a></li>
          <li><a href="<?php echo $__base; ?>diseases.php">Diseases</a></li>
          <li><a href="<?php echo $__base; ?>doctors.php">Doctors</a></li>
          <li><a href="<?php echo $__base; ?>news.php">Medical News</a></li>
          <li><a href="<?php echo $__base; ?>contact.php">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Contact</h4>
        <ul class="footer-contact">
          <li><i class="fa-solid fa-phone"></i> +92 300 1112233</li>
          <li><i class="fa-solid fa-envelope"></i> <a href="mailto:info@caregroup.pk">info@caregroup.pk</a></li>
          <li><i class="fa-solid fa-location-dot"></i> Karachi, Pakistan</li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> CARE Group. All rights reserved.</p>
      <p>Made with <i class="fa-solid fa-heart" style="color:#f43f5e"></i> for better health.</p>
    </div>
  </div>
</footer>
<script src="<?php echo $__base; ?>scripts.js"></script>
