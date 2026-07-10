<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit();
}

$patient_id = $_SESSION['patient_id'];
$conn = get_db_connection();
$message = '';
$message_type = '';

$patient_stmt = $conn->prepare('SELECT full_name, username, address, profile_photo FROM patients WHERE patient_id = ? LIMIT 1');
$patient_stmt->bind_param('i', $patient_id);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result();
$patient = $patient_result ? $patient_result->fetch_assoc() : [];
$patient_stmt->close();

$patient_full_name = $patient['full_name'] ?? 'Patient';
$patient_username = $patient['username'] ?? '';
$patient_address = $patient['address'] ?? '';
$patient_photo_url = ($patient['profile_photo'] && file_exists(PATIENT_UPLOAD_DIR . $patient['profile_photo']))
    ? PATIENT_UPLOAD_URL . $patient['profile_photo']
    : 'images/patient_placeholder.jpg';

$__active = 'book';

$preselected_doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = isset($_POST['doctor_id']) ? intval($_POST['doctor_id']) : 0;
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $reason_for_visit = trim($_POST['reason_for_visit'] ?? '');

    if (!$doctor_id || !$appointment_date || !$appointment_time) {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } else {
        $check_stmt = $conn->prepare("SELECT COUNT(*) AS c FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status NOT IN ('Cancelled','Rejected')");
        $check_stmt->bind_param('iss', $doctor_id, $appointment_date, $appointment_time);
        $check_stmt->execute();
        $row = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();

        $availableSlots = care_get_available_slots($conn, $doctor_id, $appointment_date);
        // care_get_available_slots already excludes booked times, so if the chosen
        // time isn't in the list, either the doctor doesn't work that day/time,
        // or someone else just took the slot.
        if ($row && $row['c'] > 0) {
            $message = 'Selected time slot is not available. Please pick another.';
            $message_type = 'error';
        } elseif (!in_array($appointment_time, $availableSlots, true)) {
            $message = 'That time is outside the doctor\'s available schedule. Please choose a listed time slot.';
            $message_type = 'error';
        } else {
            // Pull patient contact details (required NOT NULL columns)
            $p_stmt = $conn->prepare("SELECT full_name, phone, email FROM patients WHERE patient_id=? LIMIT 1");
            $p_stmt->bind_param('i', $patient_id);
            $p_stmt->execute();
            $p_stmt->bind_result($p_name, $p_phone, $p_email);
            $p_stmt->fetch(); $p_stmt->close();

            $insert_stmt = $conn->prepare("INSERT INTO appointments
                (patient_id, doctor_id, patient_name, patient_contact, patient_email,
                 appointment_date, appointment_time, reason_for_visit, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())");
            $insert_stmt->bind_param('iissssss',
                $patient_id, $doctor_id, $p_name, $p_phone, $p_email,
                $appointment_date, $appointment_time, $reason_for_visit);
            if ($insert_stmt->execute()) {
                $message = 'Appointment booked successfully! You can track it in your dashboard.';
                $message_type = 'success';
                $preselected_doctor_id = $doctor_id;
            } else {
                $message = 'Error booking appointment: ' . htmlspecialchars($insert_stmt->error);
                $message_type = 'error';
            }
            $insert_stmt->close();
        }
    }
}

$doctors_result = @$conn->query("SELECT doctor_id, full_name, specialization, gender, email, phone, city, experience_years, profile_photo, qualification, fee, clinic_name FROM doctors ORDER BY full_name");
if (!$doctors_result) {
    $doctors_result = $conn->query("SELECT doctor_id, full_name, specialization, email, phone, city, experience_years FROM doctors ORDER BY full_name");
}
$doctors = $doctors_result ? $doctors_result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();


function ab_doctor_image($doctor) {
    if (!empty($doctor['profile_photo']) && file_exists(DOCTOR_UPLOAD_DIR . $doctor['profile_photo'])) {
        return DOCTOR_UPLOAD_URL . $doctor['profile_photo'];
    }
    $gender = $doctor['gender'] ?? '';
    if ($gender === '') {
        $lname = strtolower($doctor['full_name'] ?? '');
        $gender = 'Male';
        foreach (['ayesha','sara','hira','nimra','mariam','fatima','aisha','zara','noor','iqra'] as $k) {
            if (strpos($lname,$k)!==false) { $gender='Female'; break; }
        }
    }
    $id = (int)($doctor['doctor_id'] ?? 1);
    $idx = (int)ceil($id / 2);
    $idx = (($idx - 1) % 6) + 1;
    return $gender === 'Female' ? "images/doctor_female_{$idx}.jpg" : "images/doctor_male_{$idx}.jpg";
}

$selectedDoctor = null;
foreach ($doctors as $d) {
    if ((int)$d['doctor_id'] === $preselected_doctor_id) { $selectedDoctor = $d; break; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Medical Services | Book Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
  <style>
    .booking-theme { color: var(--text) !important; }
    .booking-theme .card, .booking-theme h5, .booking-theme h4, .booking-theme p, .booking-theme label, .booking-theme strong { color: var(--text) !important; }
    .booking-theme input, .booking-theme select, .booking-theme textarea { color: var(--text) !important; background: var(--surface) !important; border: 1px solid rgba(255,255,255,0.12); }
    .booking-theme input::placeholder, .booking-theme textarea::placeholder { color: var(--text-muted) !important; }
    .booking-theme select { -webkit-text-fill-color: var(--text) !important; color: var(--text) !important; background: var(--surface) !important; }
    .booking-theme select::-ms-expand { display: none; }
    .booking-theme option { color: var(--text) !important; background: var(--surface) !important; }
    .booking-theme option:hover,
    .booking-theme option:focus,
    .booking-theme option:checked {
      background: rgba(255,255,255,0.08) !important;
      color: var(--text) !important;
    }
    .booking-theme .doctor-meta, .booking-theme .doctor-meta span { color: var(--text-muted) !important; }
    .booking-theme .form-grid { align-items: start; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container section booking-theme">
    <div class="section-title"><h2>Book Appointment</h2><p>Pick a doctor, date and time slot.</p></div>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?>" role="alert" style="margin-bottom:1.5rem;">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>

    <div class="layout-two-col">
      <?php include 'includes/patient_sidebar.php'; ?>

      <section>
        <div class="grid" style="grid-template-columns:1fr 360px; gap:1.5rem;">
          <form class="card" method="POST">
        <h5>Doctor Selection</h5>
        <div class="form-grid">
          <div class="form-field">
            <label for="doctor_id">Select Doctor</label>
            <select id="doctor_id" name="doctor_id" required onchange="updateDoctorCard(this.value); fetchAvailableSlots();">
              <option value="">-- Choose a doctor --</option>
              <?php foreach ($doctors as $doctor): ?>
                <option value="<?php echo (int)$doctor['doctor_id']; ?>"
                        data-spec="<?php echo htmlspecialchars($doctor['specialization']); ?>"
                        data-city="<?php echo htmlspecialchars($doctor['city']); ?>"
                        data-exp="<?php echo (int)$doctor['experience_years']; ?>"
                        data-email="<?php echo htmlspecialchars($doctor['email']); ?>"
                        data-name="<?php echo htmlspecialchars($doctor['full_name']); ?>"
                        data-img="<?php echo htmlspecialchars(ab_doctor_image($doctor)); ?>"
                        data-fee="<?php echo htmlspecialchars($doctor['fee'] ?? ''); ?>"
                        data-qualification="<?php echo htmlspecialchars($doctor['qualification'] ?? ''); ?>"
                  <?php echo $preselected_doctor_id === (int)$doctor['doctor_id'] ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($doctor['full_name']); ?> (<?php echo htmlspecialchars($doctor['specialization']); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <hr style="border-color:rgba(255,255,255,0.06); margin:1rem 0;" />

        <h5>Appointment</h5>
        <div class="form-grid">
          <div class="form-field"><label for="appointment_date">Appointment Date</label><input id="appointment_date" name="appointment_date" type="date" required min="<?php echo date('Y-m-d'); ?>"></div>
          <div class="form-field">
            <label for="appointment_time">Time Slot</label>
            <select id="appointment_time" name="appointment_time" required>
              <option value="">-- Select doctor &amp; date first --</option>
            </select>
            <div class="hint" id="slotHint" style="color:var(--text-muted); font-size:0.85rem; margin-top:0.3rem;"></div>
          </div>
        </div>

        <div class="form-field full-width" style="margin-top:1rem;">
          <label for="reason_for_visit">Reason for Visit</label>
          <textarea id="reason_for_visit" name="reason_for_visit" placeholder="Describe your symptoms or reason for the appointment"></textarea>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:0.5rem; margin-top:1rem;">
          <a href="doctors.php" class="btn-secondary">Cancel</a>
          <button class="btn" type="submit">Book Appointment</button>
        </div>
      </form>

          <aside class="card" id="doctorDetailsCard">
            <h5>Doctor Details</h5>
            <?php if ($selectedDoctor): ?>
              <img id="docImg" src="<?php echo htmlspecialchars(ab_doctor_image($selectedDoctor)); ?>" alt="Doctor" style="width:100%;aspect-ratio:1/1;border-radius:12px;object-fit:cover;">
              <h4 id="docName" style="margin-top:0.6rem;"><?php echo htmlspecialchars($selectedDoctor['full_name']); ?></h4>
              <p id="docSpec" class="doctor-meta"><span><?php echo htmlspecialchars($selectedDoctor['specialization']); ?></span><span><?php echo htmlspecialchars($selectedDoctor['city']); ?></span></p>
              <p id="docExp"><strong>Experience:</strong> <?php echo (int)$selectedDoctor['experience_years']; ?> years</p>
              <p id="docQual" <?php echo empty($selectedDoctor['qualification']) ? 'style="display:none;"' : ''; ?>><strong>Qualification:</strong> <span><?php echo htmlspecialchars($selectedDoctor['qualification'] ?? ''); ?></span></p>
              <p id="docFee" <?php echo empty($selectedDoctor['fee']) ? 'style="display:none;"' : ''; ?>><strong>Fee:</strong> <span>PKR <?php echo htmlspecialchars($selectedDoctor['fee'] ?? ''); ?></span></p>
              <p id="docEmail"><strong>Email:</strong> <?php echo htmlspecialchars($selectedDoctor['email']); ?></p>
            <?php else: ?>
              <img id="docImg" src="images/patient_placeholder.jpg" alt="Doctor" style="width:100%;aspect-ratio:1/1;border-radius:12px;object-fit:cover;opacity:0.4;">
              <h4 id="docName" style="margin-top:0.6rem;">Select a doctor</h4>
              <p id="docSpec" class="doctor-meta"><span>Specialization will appear here</span></p>
              <p id="docExp" style="display:none;"></p>
              <p id="docQual" style="display:none;"></p>
              <p id="docFee" style="display:none;"></p>
              <p id="docEmail" style="display:none;"></p>
            <?php endif; ?>
            <p style="margin-top:0.5rem;">Status: <span class="span-pill" style="background:rgba(84,210,255,0.12); color:var(--accent);">Available</span></p>
          </aside>
        </div>
      </section>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>

  <script>
    function updateDoctorCard(val){
      const sel = document.getElementById('doctor_id');
      const opt = sel.options[sel.selectedIndex];
      if (!val) { return; }
      const esc = (value) => String(value || '').replace(/[&<>'"]/g, (char) => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[char]));
      const name = opt.dataset.name, spec = opt.dataset.spec, city = opt.dataset.city, exp = opt.dataset.exp, email = opt.dataset.email;
      document.getElementById('docName').textContent = name;
      document.getElementById('docSpec').innerHTML = '<span>'+esc(spec)+'</span><span>'+esc(city)+'</span>';
      const expEl = document.getElementById('docExp');
      expEl.style.display=''; expEl.innerHTML = '<strong>Experience:</strong> '+esc(exp)+' years';
      const emEl = document.getElementById('docEmail');
      emEl.style.display=''; emEl.innerHTML = '<strong>Email:</strong> '+esc(email);
      const qualEl = document.getElementById('docQual');
      if (opt.dataset.qualification) { qualEl.style.display=''; qualEl.innerHTML = '<strong>Qualification:</strong> <span>'+esc(opt.dataset.qualification)+'</span>'; }
      else { qualEl.style.display='none'; }
      const feeEl = document.getElementById('docFee');
      if (opt.dataset.fee) { feeEl.style.display=''; feeEl.innerHTML = '<strong>Fee:</strong> <span>PKR '+esc(opt.dataset.fee)+'</span>'; }
      else { feeEl.style.display='none'; }
      const img = document.getElementById('docImg');
      img.src = opt.dataset.img || 'images/patient_placeholder.jpg';
      img.style.opacity = 1;
    }

    async function fetchAvailableSlots() {
      const doctorId = document.getElementById('doctor_id').value;
      const date = document.getElementById('appointment_date').value;
      const timeSelect = document.getElementById('appointment_time');
      const hint = document.getElementById('slotHint');

      if (!doctorId || !date) {
        timeSelect.innerHTML = '<option value="">-- Select doctor &amp; date first --</option>';
        hint.textContent = '';
        return;
      }

      timeSelect.innerHTML = '<option value="">Loading available times...</option>';
      hint.textContent = '';

      try {
        const res = await fetch('get-available-slots.php?doctor_id=' + encodeURIComponent(doctorId) + '&date=' + encodeURIComponent(date));
        const data = await res.json();

        if (!data.success) {
          timeSelect.innerHTML = '<option value="">-- Unable to load times --</option>';
          hint.textContent = data.message || '';
          return;
        }

        if (!data.slots || data.slots.length === 0) {
          timeSelect.innerHTML = '<option value="">-- No available times this day --</option>';
          hint.textContent = 'This doctor has no open slots on the selected date. Try another date.';
          return;
        }

        timeSelect.innerHTML = '<option value="">-- Select time --</option>' +
          data.slots.map(s => `<option value="${s.value}">${s.label}</option>`).join('');
        hint.textContent = data.slots.length + ' time slot(s) available.';
      } catch (e) {
        timeSelect.innerHTML = '<option value="">-- Unable to load times --</option>';
        hint.textContent = 'Could not reach the server. Please try again.';
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      const doctorSelect = document.getElementById('doctor_id');
      const dateInput = document.getElementById('appointment_date');

      if (doctorSelect) {
        doctorSelect.addEventListener('change', () => {
          updateDoctorCard(doctorSelect.value);
          fetchAvailableSlots();
        });
      }
      if (dateInput) {
        dateInput.addEventListener('change', fetchAvailableSlots);
      }

      if (doctorSelect && dateInput && doctorSelect.value && dateInput.value) {
        fetchAvailableSlots();
      }
    });
  </script>
</body>
</html>
