<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Contact Us</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<main class="container">
  <section class="section animated-fade">

    <!-- Hero Bar -->
    <div class="contact-hero-bar">
      <div class="hero-icon">
        <i class="fa-solid fa-hospital"></i>
      </div>
      <div>
        <h1>Contact CARE Group</h1>
        <p>Reach out for appointments, questions, or support from our dedicated care team.</p>
      </div>
    </div>

    <!-- Main 2-column Grid -->
    <div class="contact-grid">

      <!-- ===== LEFT COLUMN ===== -->
      <div class="contact-left">

        <!-- Contact Info Card -->
        <div class="card" style="padding:1.5rem;">
          <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-soft);margin:0 0 1rem;">Contact Information</p>

          <div class="contact-info-row">
            <div class="contact-info-icon"><i class="fa-solid fa-phone"></i></div>
            <div>
              <div class="contact-info-label">Phone</div>
              <div class="contact-info-val">+92 300 111 2233</div>
            </div>
          </div>

          <div class="contact-info-row">
            <div class="contact-info-icon"><i class="fa-solid fa-envelope"></i></div>
            <div>
              <div class="contact-info-label">Email</div>
              <div class="contact-info-val">info@caregroup.pk</div>
            </div>
          </div>

          <div class="contact-info-row">
            <div class="contact-info-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <div class="contact-info-label">Address</div>
              <div class="contact-info-val">CARE Group HQ, Karachi, Pakistan</div>
            </div>
          </div>

          <!-- Social Links -->
          <div class="contact-social">
            <a href="#" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" title="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>

        <!-- Opening Hours Card -->
        <div class="card" style="padding:1.5rem;">
          <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-soft);margin:0 0 1rem;">Opening Hours</p>

          <div class="contact-hours-row">
            <span class="day">Monday – Friday</span>
            <span class="time">9:00 AM – 7:00 PM</span>
          </div>
          <div class="contact-hours-row">
            <span class="day">Saturday</span>
            <span class="time">10:00 AM – 4:00 PM</span>
          </div>
          <div class="contact-hours-row closed">
            <span class="day">Sunday</span>
            <span class="time">Closed</span>
          </div>

          <p style="margin:0.85rem 0 0;font-size:0.82rem;color:var(--text-muted);display:flex;align-items:center;gap:0.5rem;">
            <span class="span-pill" style="font-size:0.75rem;">Open Now</span>
            We're available today — Mon to Fri
          </p>
        </div>

      </div><!-- /contact-left -->

      <!-- ===== RIGHT COLUMN: FORM ===== -->
      <div class="card contact-form-card">
        <h2>Send Us a Message</h2>
        <p class="sub">We'll get back to you within one business day.</p>

        <?php if (!empty($_SESSION['contact_success'])): ?>
          <div class="alert alert-success"><?= htmlspecialchars($_SESSION['contact_success']) ?></div>
          <?php unset($_SESSION['contact_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['contact_error'])): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['contact_error']) ?></div>
          <?php unset($_SESSION['contact_error']); ?>
        <?php endif; ?>

        <form id="contactForm" action="contact_submit.php" method="POST" novalidate>
          <div class="form-grid">

            <div class="form-field">
              <label for="contactName">Full Name</label>
              <input id="contactName" name="name" type="text" placeholder="Your full name" required maxlength="150" />
            </div>

            <div class="form-field">
              <label for="contactPhone">Phone Number</label>
              <input id="contactPhone" name="phone" type="tel" placeholder="+92 300 …" required maxlength="30" pattern="^[\d\s\+\-]{7,30}$" title="Enter a valid phone number using digits, spaces, plus sign or hyphens." />
            </div>

            <div class="form-field full-width">
              <label for="contactEmail">Email Address</label>
              <input id="contactEmail" name="email" type="email" placeholder="your.email@example.com" required />
            </div>

            <div class="form-field full-width">
              <label for="contactSubject">Subject</label>
              <select id="contactSubject" name="subject">
                <option>General Inquiry</option>
                <option>Book Appointment</option>
                <option>Technical Support</option>
                <option>Feedback</option>
                <option>Emergency Contact</option>
              </select>
            </div>

            <div class="form-field full-width">
              <label for="contactMessage">Message</label>
              <textarea id="contactMessage" name="message" placeholder="Write your message here…" required></textarea>
            </div>

            <div class="form-field full-width">
              <button class="btn" type="submit">
                <i class="fa-solid fa-paper-plane"></i> Send Message
              </button>
            </div>

          </div>
        </form>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactForm');
            if (!form) return;
            form.addEventListener('submit', function(event) {
              if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
              }
            });
          });
        </script>

        <!-- Trust Badges -->
        <div class="contact-trust">
          <div class="contact-trust-item">
            <div class="trust-icon"><i class="fa-solid fa-clock"></i></div>
            Response within 24 hours on business days
          </div>
          <div class="contact-trust-item">
            <div class="trust-icon"><i class="fa-solid fa-shield-halved"></i></div>
            Your information is kept private &amp; secure
          </div>
        </div>

      </div><!-- /form card -->

    </div><!-- /contact-grid -->
  </section>
</main>

<?php include 'includes/footer.php'; ?>
<script src="scripts.js"></script>
</body>
</html>