<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Diseases & Health Guide</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<main class="container">

  <!-- Category quick links -->
  <section class="section">
    <div class="section-title">
      <h2>Browse by Category</h2>
      <p>Click a category to filter the disease list below.</p>
    </div>
    <div class="grid section-cards">
      <?php
      $cats = [
        ['Cardiology',       'fa-heart-pulse',      'Heart and vascular conditions, symptom alerts, and prevention tips.'],
        ['Orthopedics',      'fa-bone',             'Bone, joint, and muscle health advice for active recovery.'],
        ['Pediatrics',       'fa-child',            'Child health conditions, fever care, and growth monitoring.'],
        ['Neurology',        'fa-brain',            'Brain and nerve conditions with prevention and treatment guidance.'],
        ['Pulmonology',      'fa-lungs',            'Respiratory system diseases and breathing disorder management.'],
        ['Gastroenterology', 'fa-circle-dot',       'Digestive system disorders, diet advice, and treatment options.'],
        ['Dermatology',      'fa-hand-dots',        'Skin conditions, rashes, and dermatological treatment paths.'],
        ['Endocrinology',    'fa-syringe',          'Hormonal and metabolic conditions including diabetes management.'],
      ];
      foreach ($cats as $c): ?>
        <article class="card category-card" data-category="<?php echo $c[0]; ?>" style="cursor:pointer;" role="button" tabindex="0">
          <div style="font-size:1.6rem;color:var(--primary);margin-bottom:0.6rem;"><i class="fa-solid <?php echo $c[1]; ?>"></i></div>
          <h3 style="margin:0 0 0.35rem;"><?php echo $c[0]; ?></h3>
          <p style="margin:0;font-size:0.88rem;color:var(--text-muted);"><?php echo $c[2]; ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Disease list -->
  <section class="section">
    <div class="section-title" style="justify-content:space-between;flex-wrap:wrap;gap:0.5rem;display:flex;align-items:flex-end;">
      <div>
        <h2>Disease Guide</h2>
        <p>Click any condition to view full details, symptoms, prevention, and treatment options.</p>
      </div>
      <span id="diseaseCount" style="font-size:0.85rem;color:var(--text-muted);"></span>
    </div>
    <div class="grid section-cards" id="diseaseList">
      <?php
      $diseases = [
        ['Hypertension',        'Cardiology',       'High blood pressure affecting heart and circulation.',    'fa-heart-crack'],
        ['Angina Pectoris',     'Cardiology',       'Chest pain from restricted blood flow to the heart.',     'fa-heart'],
        ['Heart Failure',       'Cardiology',       'Heart unable to pump enough blood to meet body needs.',   'fa-heart-pulse'],
        ['Osteoarthritis',      'Orthopedics',      'Joint pain and stiffness from cartilage wear and tear.',  'fa-bone'],
        ['Fractures',           'Orthopedics',      'Broken bones requiring immediate medical attention.',     'fa-bandage'],
        ['Scoliosis',           'Orthopedics',      'Abnormal lateral curvature of the spine.',               'fa-person'],
        ['Asthma',              'Pediatrics',       'Chronic airway inflammation causing breathing difficulty.','fa-lungs'],
        ['Chickenpox',          'Pediatrics',       'Highly contagious viral infection with blister rash.',    'fa-virus'],
        ['Dengue Fever',        'Pediatrics',       'Mosquito-borne viral disease common in tropical regions.','fa-mosquito'],
        ['Migraine',            'Neurology',        'Severe headaches with light sensitivity and nausea.',     'fa-brain'],
        ['Epilepsy',            'Neurology',        'Neurological disorder causing recurrent seizures.',       'fa-bolt'],
        ['Alzheimer\'s',        'Neurology',        'Progressive memory and cognitive function decline.',      'fa-person-circle-question'],
        ['Pneumonia',           'Pulmonology',      'Lung infection causing cough, fever, and difficulty breathing.','fa-lungs-virus'],
        ['Tuberculosis',        'Pulmonology',      'Bacterial infection primarily affecting the lungs.',      'fa-bacterium'],
        ['COPD',                'Pulmonology',      'Chronic airflow obstruction due to emphysema or bronchitis.','fa-wind'],
        ['GERD',                'Gastroenterology', 'Chronic acid reflux causing heartburn and damage.',       'fa-fire-flame-curved'],
        ['Peptic Ulcer',        'Gastroenterology', 'Painful sores in the stomach or small intestine lining.','fa-circle-dot'],
        ['Hepatitis B',         'Gastroenterology', 'Viral liver infection that can become chronic.',          'fa-shield-virus'],
        ['Eczema',              'Dermatology',      'Skin inflammation causing itchy, red, and cracked patches.','fa-hand-dots'],
        ['Psoriasis',           'Dermatology',      'Autoimmune condition causing rapid skin cell turnover.',  'fa-person-rays'],
        ['Diabetes Type 2',     'Endocrinology',    'Metabolic disorder with high blood sugar levels.',        'fa-syringe'],
        ['Hypothyroidism',      'Endocrinology',    'Underactive thyroid leading to fatigue and weight gain.','fa-circle-half-stroke'],
      ];
      foreach ($diseases as $d): ?>
        <article class="card disease-card"
                 data-name="<?php echo htmlspecialchars($d[0]); ?>"
                 data-category="<?php echo htmlspecialchars($d[1]); ?>"
                 style="cursor:pointer;"
                 role="button" tabindex="0">
          <div style="font-size:1.4rem;color:var(--primary);margin-bottom:0.5rem;"><i class="fa-solid <?php echo $d[3]; ?>"></i></div>
          <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.3rem;"><?php echo htmlspecialchars($d[1]); ?></div>
          <h3 style="margin:0 0 0.35rem;font-size:1rem;"><?php echo htmlspecialchars($d[0]); ?></h3>
          <p style="margin:0;font-size:0.88rem;color:var(--text-muted);"><?php echo htmlspecialchars($d[2]); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div id="diseaseEmptyState" class="card empty-state" style="display:none;text-align:center;padding:2.5rem;">
      <div style="font-size:2.5rem;margin-bottom:0.75rem;">🔎</div>
      <h3>No diseases match your search</h3>
      <p style="color:var(--text-muted);">Try a different keyword or reset the category filter.</p>
      <button class="btn-secondary" onclick="document.getElementById('diseaseSearch').value='';document.getElementById('diseaseCategory').value='all';refreshDiseaseList();" style="margin-top:0.75rem;">Reset Filters</button>
    </div>
  </section>

  <!-- Detail Panel -->
  <section class="section">
    <div class="section-title">
      <h2>Condition Details</h2>
      <p>Select a condition above to see full medical information.</p>
    </div>
    <div class="card" id="diseaseDetail" style="padding:1.75rem;">
      <div style="text-align:center;padding:1.5rem 1rem;color:var(--text-muted);">
        <div style="font-size:2.5rem;margin-bottom:0.5rem;">💊</div>
        <h3 style="margin:0 0 0.4rem;">Select a condition above</h3>
        <p style="margin:0;font-size:0.9rem;">Choose any disease card to view symptoms, prevention tips, and treatment guidance.</p>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section">
    <div class="card" style="padding:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
      <div>
        <h3 style="margin:0 0 0.3rem;">Experiencing any of these symptoms?</h3>
        <p style="margin:0;color:var(--text-muted);font-size:0.9rem;">Book an appointment with one of our specialist doctors today.</p>
      </div>
      <a href="doctors.php" class="btn"><i class="fa-solid fa-calendar-check"></i> Book Appointment</a>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
<script src="scripts.js"></script>
<script>
// Extended disease guide data
const diseaseGuide = {
  'Hypertension': {
    category:'Cardiology',
    symptoms:'Headaches, shortness of breath, nosebleeds, flushing, dizziness, chest pain.',
    info:'High blood pressure forces the heart to work harder, damaging arteries and increasing risk of heart attack and stroke.',
    prevention:'Reduce salt intake, maintain healthy weight, exercise regularly, limit alcohol, quit smoking.',
    cure:'Lifestyle changes and antihypertensive medications prescribed by a cardiologist. Regular monitoring is essential.'
  },
  'Angina Pectoris': {
    category:'Cardiology',
    symptoms:'Chest pain or pressure, pain spreading to arms/neck/jaw, shortness of breath, nausea.',
    info:'Caused by reduced blood flow to heart muscle, often triggered by exertion or stress.',
    prevention:'Control blood pressure and cholesterol, quit smoking, maintain healthy weight, exercise.',
    cure:'Nitrates, beta-blockers, and in some cases coronary angioplasty or bypass surgery.'
  },
  'Heart Failure': {
    category:'Cardiology',
    symptoms:'Fatigue, shortness of breath, swollen legs/feet, rapid heartbeat, persistent cough.',
    info:'The heart muscle is weakened and cannot pump sufficient blood to meet the body\'s demands.',
    prevention:'Control hypertension, maintain healthy lifestyle, avoid excessive alcohol, follow doctor guidance.',
    cure:'Medications (ACE inhibitors, diuretics, beta-blockers), cardiac devices, or surgery in severe cases.'
  },
  'Osteoarthritis': {
    category:'Orthopedics',
    symptoms:'Joint pain, stiffness (especially morning), swelling, reduced range of motion, grating sensation.',
    info:'The protective cartilage that cushions the ends of bones wears down over time.',
    prevention:'Maintain healthy weight, keep joints active, avoid repetitive strain, strengthen muscles around joints.',
    cure:'Physical therapy, pain medications, cortisone injections, and in severe cases joint replacement surgery.'
  },
  'Fractures': {
    category:'Orthopedics',
    symptoms:'Intense pain, swelling, bruising, deformity, inability to move the affected area.',
    info:'A break in the bone due to injury, overuse, or osteoporosis.',
    prevention:'Adequate calcium and vitamin D, weight-bearing exercise, fall prevention strategies.',
    cure:'Immobilization (cast/splint), pain management, surgery for complex fractures, physiotherapy for rehabilitation.'
  },
  'Scoliosis': {
    category:'Orthopedics',
    symptoms:'Uneven shoulders, one shoulder blade more prominent, waist unevenness, back pain.',
    info:'An abnormal lateral curvature of the spine, often first detected in adolescence.',
    prevention:'Cannot always be prevented; early screening helps in timely management.',
    cure:'Observation for mild cases, bracing for growing children, surgery for curves greater than 45 degrees.'
  },
  'Asthma': {
    category:'Pediatrics',
    symptoms:'Wheezing, shortness of breath, chest tightness, coughing (especially at night or early morning).',
    info:'A chronic condition in which the airways narrow, swell, and produce extra mucus.',
    prevention:'Avoid triggers (dust, smoke, allergens), keep home clean, use air purifiers.',
    cure:'Reliever inhalers (short-acting bronchodilators), controller inhalers (corticosteroids), allergy management.'
  },
  'Chickenpox': {
    category:'Pediatrics',
    symptoms:'Itchy blister-like rash, fever, tiredness, loss of appetite.',
    info:'A highly contagious viral infection caused by the varicella-zoster virus.',
    prevention:'Varicella vaccine is the most effective prevention. Avoid contact with infected individuals.',
    cure:'Antihistamines for itching, rest, fluids; antiviral medication in severe cases or high-risk individuals.'
  },
  'Dengue Fever': {
    category:'Pediatrics',
    symptoms:'High fever, severe headache, pain behind eyes, joint/muscle pain, skin rash, mild bleeding.',
    info:'A mosquito-borne viral disease caused by the Aedes mosquito, common in Pakistan.',
    prevention:'Eliminate mosquito breeding sites, use repellents, wear protective clothing.',
    cure:'No specific antiviral treatment; supportive care including hydration, pain relievers (avoid aspirin).'
  },
  'Migraine': {
    category:'Neurology',
    symptoms:'Severe throbbing headache, nausea, vomiting, sensitivity to light and sound, visual disturbances (aura).',
    info:'A complex neurological condition that causes debilitating headache attacks lasting hours to days.',
    prevention:'Identify and avoid triggers, manage stress, regular sleep schedule, limit caffeine.',
    cure:'Pain relievers, triptans, anti-nausea medications; preventive medications for frequent migraines.'
  },
  'Epilepsy': {
    category:'Neurology',
    symptoms:'Recurrent seizures, temporary confusion, staring spells, muscle stiffening, loss of consciousness.',
    info:'A neurological disorder characterized by unpredictable seizures caused by abnormal brain activity.',
    prevention:'Cannot always be prevented; managing known triggers reduces seizure frequency.',
    cure:'Anti-seizure medications; surgery, nerve stimulation, or dietary therapy for drug-resistant cases.'
  },
  "Alzheimer's": {
    category:'Neurology',
    symptoms:'Memory loss disrupting daily life, confusion, difficulty with words, impaired judgment, personality changes.',
    info:'A progressive brain disease that slowly destroys memory and thinking skills.',
    prevention:'Mental and physical activity, healthy diet, social engagement, managing cardiovascular risk factors.',
    cure:'No cure; medications manage symptoms and slow progression. Supportive care is essential.'
  },
  'Pneumonia': {
    category:'Pulmonology',
    symptoms:'Chest pain with breathing, cough with phlegm, fatigue, fever, chills, shortness of breath.',
    info:'An infection that inflames the air sacs in one or both lungs.',
    prevention:'Pneumococcal vaccine, flu vaccine, good hygiene, quit smoking.',
    cure:'Antibiotics (bacterial), antivirals (viral) or antifungals (fungal); hospitalization in severe cases.'
  },
  'Tuberculosis': {
    category:'Pulmonology',
    symptoms:'Persistent cough (3+ weeks), coughing blood, chest pain, unintentional weight loss, night sweats.',
    info:'A serious bacterial infection caused by Mycobacterium tuberculosis, primarily affecting lungs.',
    prevention:'BCG vaccination, early diagnosis and treatment of active cases, proper ventilation.',
    cure:'Combination antibiotics taken for 6-9 months; directly observed therapy (DOT) for compliance.'
  },
  'COPD': {
    category:'Pulmonology',
    symptoms:'Chronic cough, shortness of breath, wheezing, chest tightness, frequent respiratory infections.',
    info:'A group of progressive lung diseases (emphysema, chronic bronchitis) blocking airflow.',
    prevention:'Quit smoking, avoid air pollution and chemical fumes, early diagnosis.',
    cure:'Bronchodilators, corticosteroids, pulmonary rehabilitation; oxygen therapy for severe cases.'
  },
  'GERD': {
    category:'Gastroenterology',
    symptoms:'Heartburn, regurgitation, difficulty swallowing, chest pain, chronic cough, hoarseness.',
    info:'Stomach acid flows back into the esophagus, irritating its lining.',
    prevention:'Avoid trigger foods, eat smaller meals, do not lie down after eating, maintain healthy weight.',
    cure:'Antacids, H2 blockers, proton pump inhibitors; surgery in severe/unresponsive cases.'
  },
  'Peptic Ulcer': {
    category:'Gastroenterology',
    symptoms:'Burning stomach pain, bloating, heartburn, nausea, dark/tarry stools in severe cases.',
    info:'Open sores on the lining of the stomach or small intestine caused by H. pylori or NSAIDs.',
    prevention:'Avoid overuse of NSAIDs, limit alcohol, quit smoking, treat H. pylori infection promptly.',
    cure:'Antibiotics for H. pylori, acid-reducing medications, avoiding trigger substances.'
  },
  'Hepatitis B': {
    category:'Gastroenterology',
    symptoms:'Jaundice, dark urine, fatigue, abdominal pain, loss of appetite, joint pain.',
    info:'A viral infection attacking the liver, which can cause both acute and chronic liver disease.',
    prevention:'Hepatitis B vaccine is highly effective. Avoid sharing needles, practice safe behavior.',
    cure:'Acute: supportive care. Chronic: antiviral medications to suppress the virus and protect the liver.'
  },
  'Eczema': {
    category:'Dermatology',
    symptoms:'Itchy skin, red to brownish patches, small raised bumps, thickened or cracked skin.',
    info:'An inflammatory skin condition causing itchy and inflamed patches, often in children.',
    prevention:'Moisturize regularly, avoid harsh soaps, identify and avoid personal triggers.',
    cure:'Topical corticosteroids, antihistamines, immunosuppressants; biologics for severe cases.'
  },
  'Psoriasis': {
    category:'Dermatology',
    symptoms:'Red patches covered with thick silver scales, dry cracked skin, itching, burning, swollen joints.',
    info:'An autoimmune condition that speeds up the skin cell life cycle.',
    prevention:'Cannot be prevented; managing stress, avoiding triggers, and maintaining skin moisture helps.',
    cure:'Topical creams, light therapy (phototherapy), oral/injectable medications including biologics.'
  },
  'Diabetes Type 2': {
    category:'Endocrinology',
    symptoms:'Increased thirst, frequent urination, fatigue, blurred vision, slow-healing sores, frequent infections.',
    info:'Insulin resistance causes blood sugar levels to remain elevated, damaging organs over time.',
    prevention:'Maintain healthy weight, exercise regularly, eat a balanced diet, avoid smoking.',
    cure:'Lifestyle changes, oral medications (metformin), insulin therapy; regular monitoring is essential.'
  },
  'Hypothyroidism': {
    category:'Endocrinology',
    symptoms:'Fatigue, weight gain, constipation, sensitivity to cold, dry skin, slowed heart rate, depression.',
    info:'The thyroid gland does not produce enough thyroid hormone to keep the body functioning normally.',
    prevention:'Cannot usually be prevented; early detection through screening is important.',
    cure:'Daily synthetic thyroid hormone (levothyroxine); dosage adjusted through regular blood tests.'
  }
};

function refreshDiseaseList() {
  const query = document.getElementById('diseaseSearch')?.value.trim().toLowerCase() || '';
  const category = document.getElementById('diseaseCategory')?.value || 'all';
  const cards = Array.from(document.querySelectorAll('.disease-card'));
  const empty = document.getElementById('diseaseEmptyState');
  const countEl = document.getElementById('diseaseCount');
  let visible = 0;
  cards.forEach(card => {
    const name = card.dataset.name.toLowerCase();
    const cardCat = card.dataset.category;
    const matches = (!query || name.includes(query)) && (category === 'all' || cardCat === category);
    card.style.display = matches ? '' : 'none';
    if (matches) visible++;
  });
  if (countEl) countEl.textContent = visible + ' condition' + (visible !== 1 ? 's' : '') + ' shown';
  if (empty) empty.style.display = visible === 0 ? 'block' : 'none';
}

document.addEventListener('DOMContentLoaded', () => {
  const searchEl = document.getElementById('diseaseSearch');
  const catEl    = document.getElementById('diseaseCategory');
  const detailEl = document.getElementById('diseaseDetail');

  if (searchEl) searchEl.addEventListener('input', refreshDiseaseList);
  if (catEl)    catEl.addEventListener('change', refreshDiseaseList);
  refreshDiseaseList();

  // Category card click → filter
  document.querySelectorAll('.category-card').forEach(card => {
    card.addEventListener('click', () => {
      const val = card.dataset.category;
      if (catEl) { catEl.value = val; refreshDiseaseList(); }
      document.getElementById('diseaseList')?.scrollIntoView({ behavior:'smooth', block:'start' });
    });
  });

  // Disease card click → show detail
  document.querySelectorAll('.disease-card').forEach(card => {
    card.addEventListener('click', () => {
      document.querySelectorAll('.disease-card').forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      const name = card.dataset.name;
      const d = diseaseGuide[name];
      if (!d || !detailEl) return;
      detailEl.innerHTML = `
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem;">
          <div>
            <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:0.3rem;">${d.category}</div>
            <h3 style="margin:0;font-size:1.4rem;">${name}</h3>
          </div>
          <a href="doctors.php?specialty=${encodeURIComponent(d.category)}" class="btn" style="white-space:nowrap;"><i class="fa-solid fa-calendar-check"></i> Book Specialist</a>
        </div>
        <div class="disease-detail-tabs">
          <button class="disease-detail-tab active" data-tab="symptoms">Symptoms</button>
          <button class="disease-detail-tab" data-tab="info">About</button>
          <button class="disease-detail-tab" data-tab="prevention">Prevention</button>
          <button class="disease-detail-tab" data-tab="cure">Treatment</button>
        </div>
        <div id="dtab-symptoms" class="disease-tab-content active">
          <p style="color:var(--text-muted);line-height:1.7;">${d.symptoms}</p>
        </div>
        <div id="dtab-info" class="disease-tab-content">
          <p style="color:var(--text-muted);line-height:1.7;">${d.info}</p>
        </div>
        <div id="dtab-prevention" class="disease-tab-content">
          <p style="color:var(--text-muted);line-height:1.7;">${d.prevention}</p>
        </div>
        <div id="dtab-cure" class="disease-tab-content">
          <p style="color:var(--text-muted);line-height:1.7;">${d.cure}</p>
        </div>
      `;
      detailEl.querySelectorAll('.disease-detail-tab').forEach(btn => {
        btn.addEventListener('click', () => {
          detailEl.querySelectorAll('.disease-detail-tab').forEach(b => b.classList.remove('active'));
          detailEl.querySelectorAll('.disease-tab-content').forEach(c => c.classList.remove('active'));
          btn.classList.add('active');
          detailEl.querySelector('#dtab-' + btn.dataset.tab)?.classList.add('active');
        });
      });
      detailEl.scrollIntoView({ behavior:'smooth', block:'nearest' });
    });
  });
});
</script>
</body>
</html>
