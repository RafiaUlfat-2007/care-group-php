<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Medical News & Inventions</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<main class="container">

  <section class="section animated-fade">
    <div class="section-title">
      <h2>Medical News &amp; Inventions</h2>
      <p>Stay updated with the newest breakthroughs in medical science, health research, and wellness innovation.</p>
    </div>

    <!-- Filter bar -->
    <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:1.5rem;" id="newsTabs">
      <button class="tab active" data-filter="all">All</button>
      <button class="tab" data-filter="Research">Research</button>
      <button class="tab" data-filter="Wellness">Wellness</button>
      <button class="tab" data-filter="Innovation">Innovation</button>
      <button class="tab" data-filter="Warning">Health Alert</button>
    </div>

    <!-- Featured article -->
    <div class="card news-featured" data-tag="Innovation" style="padding:1.5rem;margin-bottom:1.5rem;">
      <div>
        <span class="news-pill news-pill-innovation">Innovation</span>
        <h2 style="margin:0.5rem 0 0.75rem;font-size:1.35rem;">AI-Assisted Diagnostics Reduce Misdiagnosis by 40%</h2>
        <p style="color:var(--text-muted);line-height:1.7;margin:0 0 0.75rem;">
          A landmark study from leading Pakistani medical institutions confirms that AI-powered diagnostic tools now
          assist radiologists and pathologists in detecting conditions such as cancer, pneumonia, and cardiac abnormalities
          with a significantly higher accuracy rate — cutting misdiagnosis rates by up to 40%.
        </p>
        <p class="news-card-date"><i class="fa-regular fa-calendar"></i> June 2025 &nbsp;|&nbsp; <i class="fa-solid fa-tag"></i> Innovation in Medical Science</p>
        <a href="#" class="btn-secondary" style="margin-top:0.5rem;">Read More</a>
      </div>
      <img src="https://media.istockphoto.com/id/1319031310/photo/doctor-writing-a-medical-prescription.jpg?s=612x612&w=0&k=20&c=DWZGM8lBb5Bun7cbxhKT1ruVxRC_itvFzA9jxgoA0N8=" alt="AI Diagnostics" />
    </div>

    <!-- News grid -->
    <div class="grid section-cards" id="newsGrid">
      <?php
      $articles = [
        ['Research',    'news-pill-research',    'New Cardiac Device Shortens Recovery Time',
         'Healthcare teams are adopting a next-generation implantable cardiac device that shortens post-surgery recovery from 8 weeks to just 4 weeks, significantly improving patient quality of life.',
         'May 2025'],
        ['Wellness',    'news-pill-wellness',    'Top 5 Daily Habits for Stronger Immunity',
         'New research confirms that regular sleep, hydration, balanced diet, moderate exercise, and stress management are the five most impactful daily habits for long-term immune resilience.',
         'April 2025'],
        ['Innovation',  'news-pill-innovation',  'Telehealth Platforms Reach Remote Pakistan',
         'Digital consultation services now reach patients in Balochistan, FATA, and Gilgit-Baltistan — areas previously underserved by specialist healthcare.',
         'March 2025'],
        ['Research',    'news-pill-research',    'Breakthrough in Dengue Vaccine Trials',
         'Pakistani researchers in collaboration with WHO have reported promising Phase 3 trial results for a new dengue vaccine, with 85% efficacy in preventing severe dengue infection.',
         'February 2025'],
        ['Warning',     'news-pill-warning',     'Rising Antibiotic Resistance: What You Should Know',
         'The Pakistan Medical Association warns of growing antibiotic resistance across major cities. Patients are urged not to self-medicate and to complete full antibiotic courses prescribed by certified doctors.',
         'January 2025'],
        ['Wellness',    'news-pill-wellness',    'Diabetes Prevention Through Lifestyle Changes',
         'A new national health report highlights that up to 60% of Type 2 diabetes cases in Pakistan could be prevented through dietary changes, physical activity, and early screening.',
         'December 2024'],
        ['Innovation',  'news-pill-innovation',  'Robotic Surgery Now Available in Karachi',
         'CARE Group partner hospitals in Karachi now offer robotic-assisted surgery for orthopedic and cardiac procedures, reducing incision size, blood loss, and recovery time.',
         'November 2024'],
        ['Research',    'news-pill-research',    'Mental Health Awareness Growing in Urban Pakistan',
         'A nationwide survey shows a 35% increase in patients seeking mental health consultations compared to 2022, reflecting reduced stigma and greater access to psychiatric services.',
         'October 2024'],
        ['Warning',     'news-pill-warning',     'Hepatitis C Awareness Campaign Launched',
         'Pakistan\'s Ministry of National Health Services has launched a nationwide campaign to screen and treat Hepatitis C, targeting over 5 million undiagnosed cases in rural areas.',
         'September 2024'],
      ];
      foreach ($articles as $a): ?>
        <article class="card news-article" data-tag="<?php echo $a[0]; ?>">
          <span class="news-pill <?php echo $a[1]; ?>"><?php echo $a[0] === 'Warning' ? 'Health Alert' : $a[0]; ?></span>
          <h3 style="margin:0.5rem 0 0.6rem;font-size:1rem;"><?php echo htmlspecialchars($a[2]); ?></h3>
          <p style="color:var(--text-muted);font-size:0.88rem;line-height:1.65;margin:0;"><?php echo htmlspecialchars($a[3]); ?></p>
          <p class="news-card-date"><i class="fa-regular fa-calendar"></i> <?php echo $a[4]; ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- CTA -->
  <section class="section">
    <div class="card" style="padding:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
      <div>
        <h3 style="margin:0 0 0.3rem;">Have a medical concern?</h3>
        <p style="margin:0;color:var(--text-muted);font-size:0.9rem;">Consult one of our qualified specialists today — no long waiting queues.</p>
      </div>
      <a href="doctors.php" class="btn"><i class="fa-solid fa-calendar-check"></i> Book Appointment</a>
    </div>
  </section>

</main>
<?php include 'includes/footer.php'; ?>
<script src="scripts.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const tabs = document.querySelectorAll('#newsTabs .tab');
  const articles = document.querySelectorAll('.news-article');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const filter = tab.dataset.filter;
      articles.forEach(a => {
        a.style.display = (filter === 'all' || a.dataset.tag === filter) ? '' : 'none';
      });
    });
  });
});
</script>
</body>
</html>
