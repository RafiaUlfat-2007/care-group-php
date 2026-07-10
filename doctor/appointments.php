<?php
require_once __DIR__ . '/config.php';
require_doctor_login();

$doctorId = (int)$_SESSION['doctor_id'];
$conn = get_db_connection();

$ALLOWED_STATUSES = ['Pending','Accepted','Confirmed','Completed','Cancelled','Rejected'];

function doctor_fetch_appointments($conn, $doctorId) {
    $q = "SELECT
            appointment_id AS id, patient_name AS patient, patient_contact AS contact,
            patient_email AS email, appointment_date AS date,
            TIME_FORMAT(appointment_time, '%h:%i %p') AS time,
            reason_for_visit AS reason, status
          FROM appointments
          WHERE doctor_id = ?
          ORDER BY appointment_date DESC, appointment_time DESC";
    $stmt = $conn->prepare($q);
    $stmt->bind_param('i', $doctorId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];
    $appointment_id = isset($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 0;

    if ($appointment_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid appointment selected.']);
        exit();
    }

    $chk = $conn->prepare('SELECT status FROM appointments WHERE appointment_id = ? AND doctor_id = ? LIMIT 1');
    $chk->bind_param('ii', $appointment_id, $doctorId);
    $chk->execute();
    $existing = $chk->get_result()->fetch_assoc();
    $chk->close();

    if (!$existing) {
        echo json_encode(['success' => false, 'message' => 'Appointment not found.']);
        exit();
    }

    if ($action === 'view') {
        $d = $conn->prepare("SELECT appointment_id AS id, patient_name AS patient, patient_contact AS contact,
            patient_email AS email, appointment_date AS date, TIME_FORMAT(appointment_time, '%h:%i %p') AS time,
            reason_for_visit AS reason, status FROM appointments WHERE appointment_id=? AND doctor_id=? LIMIT 1");
        $d->bind_param('ii', $appointment_id, $doctorId);
        $d->execute();
        $appt = $d->get_result()->fetch_assoc();
        $d->close();
        echo json_encode(['success' => true, 'appointment' => $appt]);
        exit();
    }

    $newStatus = null;
    if ($action === 'accept' && $existing['status'] === 'Pending') $newStatus = 'Accepted';
    elseif ($action === 'reject' && in_array($existing['status'], ['Pending','Accepted','Confirmed'], true)) $newStatus = 'Rejected';
    elseif ($action === 'complete' && in_array($existing['status'], ['Accepted','Confirmed'], true)) $newStatus = 'Completed';
    elseif ($action === 'update_status') {
        $requested = $_POST['status'] ?? '';
        if (in_array($requested, $ALLOWED_STATUSES, true)) $newStatus = $requested;
    }

    if ($newStatus === null) {
        echo json_encode(['success' => false, 'message' => 'That action is not allowed for the current status.']);
        exit();
    }

    $upd = $conn->prepare('UPDATE appointments SET status=? WHERE appointment_id=? AND doctor_id=?');
    $upd->bind_param('sii', $newStatus, $appointment_id, $doctorId);
    $ok = $upd->execute();
    $upd->close();

    if (!$ok) {
        echo json_encode(['success' => false, 'message' => 'Could not update appointment.']);
        exit();
    }

    echo json_encode([
        'success' => true,
        'message' => 'Appointment marked as ' . $newStatus . '.',
        'appointments' => doctor_fetch_appointments($conn, $doctorId),
    ]);
    exit();
}

$doctor = current_doctor($conn);
if (!$doctor) { header('Location: login.php'); exit(); }

$appointments = doctor_fetch_appointments($conn, $doctorId);
$conn->close();

$__active = 'appointments';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Group | Doctor Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
  <style>
    .table-theme { color: var(--text) !important; background: transparent !important; }
    .table-theme thead th { color: var(--text) !important; border-bottom: 1px solid rgba(255,255,255,0.06) !important; background: transparent !important; }
    .table-theme tbody tr td { border-top: 1px solid rgba(255,255,255,0.03) !important; background: transparent !important; color: var(--text) !important; }
    .table-theme .span-pill { color: var(--text) !important; }
    .btn-compact { padding: 0.35rem 0.6rem; font-size: 0.85rem; border-radius: 10px; }
    .status-select { padding: 0.35rem 0.5rem; border-radius: 8px; }
    .doctor-action-cell {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
      align-items: flex-start;
      width: min(14rem, 100%);
      white-space: normal;
    }
    .doctor-action-cell .btn,
    .doctor-action-cell .status-select {
      max-width: 100%;
    }
    th.actions-col,
    .doctor-action-cell {
      width: min(14rem, 100%);
    }
    .doctor-action-cell button,
    .doctor-action-cell .btn-secondary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 0.45rem 0.9rem;
      border-radius: 10px;
      border: 1px solid var(--primary-500);
      background: var(--surface);
      color: var(--primary) !important;
      text-decoration: none;
      box-shadow: none;
      margin: 0;
      box-sizing: border-box;
    }
    .doctor-action-cell button:hover,
    .doctor-action-cell .btn-secondary:hover {
      background: var(--primary-50);
      border-color: var(--primary);
      transform: translateY(0);
    }
    .doctor-action-cell .status-select {
      width: 100%;
      box-sizing: border-box;
      padding: 0.45rem 0.75rem;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title"><h2>Appointments</h2><p>Review requests, accept or reject, and track appointment history.</p></div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>

      <section>
        <div id="pageMessage"></div>

        <div class="card">
          <div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
            <input id="q" class="search-input" placeholder="Search by patient or date..." />
            <select id="statusFilter">
              <option value="all">All Statuses</option>
              <option value="pending">Pending</option>
              <option value="confirmed">Confirmed</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
            <input id="dateFilter" type="date" />
            <button id="filterBtn" class="btn" onclick="filterRows()">Filter</button>
          </div>

          <div style="overflow:auto; margin-top:1rem;">
            <table class="table table-theme">
              <thead><tr><th>Patient</th><th>Contact</th><th>Date</th><th>Time</th><th>Status</th><th class="actions-col">Action</th></tr></thead>
              <tbody id="appointmentsList"></tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </main>

  <div class="modal fade" id="appointmentDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Appointment Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <dl class="row">
            <dt class="col-5">Patient</dt><dd class="col-7" id="detailPatient"></dd>
            <dt class="col-5">Contact</dt><dd class="col-7" id="detailContact"></dd>
            <dt class="col-5">Email</dt><dd class="col-7" id="detailEmail"></dd>
            <dt class="col-5">Date</dt><dd class="col-7" id="detailDate"></dd>
            <dt class="col-5">Time</dt><dd class="col-7" id="detailTime"></dd>
            <dt class="col-5">Status</dt><dd class="col-7" id="detailStatus"></dd>
            <dt class="col-5">Reason for Visit</dt><dd class="col-7" id="detailReason"></dd>
          </dl>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script>
    let appointments = <?php echo json_encode($appointments, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    const STATUS_OPTIONS = ['Pending','Confirmed','Completed','Cancelled'];

    function actionButtons(item) {
      let btns = `<button class="btn-secondary btn-sm btn-compact me-1" onclick="viewAppointment('${item.id}')">View</button>`;
      if (item.status === 'Pending') {
        // btns += `<button class="btn btn-secondary btn-sm btn-compact me-1" onclick="doAction('${item.id}','accept')">Accept</button>`;
        // btns += `<button class="btn-secondary btn-sm btn-compact me-1" onclick="doAction('${item.id}','reject')">Reject</button>`;
      } else if (item.status === 'Accepted' || item.status === 'Confirmed') {
        btns += `<button class="btn-secondary btn-sm btn-compact me-1" onclick="doAction('${item.id}','complete')">Complete</button>`;
        btns += `<button class="btn-secondary btn-sm btn-compact me-1" onclick="doAction('${item.id}','cancel')">Cancel</button>`;
      }
      const opts = STATUS_OPTIONS.map(s => `<option value="${s}"${s===item.status?' selected':''}>${s}</option>`).join('');
      btns += `<select class="status-select" onchange="updateStatus('${item.id}', this.value)">${opts}</select>`;
      return btns;
    }

    function renderAppointments(list) {
      const tbody = document.getElementById('appointmentsList');
      if (!list || list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments found.</td></tr>`;
        return;
      }
      tbody.innerHTML = list.map(item => `
        <tr>
          <td>${item.patient}</td>
          <td>${item.contact || ''}</td>
          <td>${item.date}</td>
          <td>${item.time}</td>
          <td><span class="badge-pill badge-${item.status.toLowerCase()}">${item.status}</span></td>
          <td class="doctor-action-cell">${actionButtons(item)}</td>
        </tr>
      `).join('');
    }

    function filterRows() {
      const q = document.getElementById('q').value.toLowerCase();
      const status = document.getElementById('statusFilter').value;
      const date = document.getElementById('dateFilter').value;
      const filtered = appointments.filter(item => {
        const text = `${item.patient} ${item.contact} ${item.date} ${item.time} ${item.status}`.toLowerCase();
        if (q && !text.includes(q)) return false;
        if (status !== 'all' && item.status.toLowerCase() !== status) return false;
        if (date && item.date !== date) return false;
        return true;
      });
      renderAppointments(filtered);
    }

    function showMessage(message, type = 'success') {
      const box = document.getElementById('pageMessage');
      box.innerHTML = `<div class="alert alert-${type}" role="alert">${message}</div>`;
      setTimeout(() => { box.innerHTML = ''; }, 5000);
    }

    async function postAction(payload) {
      const formData = new FormData();
      Object.keys(payload).forEach(k => formData.append(k, payload[k]));
      const res = await fetch(window.location.href, { method: 'POST', body: formData });
      return res.json();
    }

    async function doAction(id, action) {
      const labels = { accept: 'accept', reject: 'reject / cancel', complete: 'mark as completed' };
      if (!confirm(`Are you sure you want to ${labels[action] || action} this appointment?`)) return;
      try {
        const data = await postAction({ action, appointment_id: id });
        if (!data.success) { showMessage(data.message || 'Action failed.', 'danger'); return; }
        appointments = data.appointments || [];
        filterRows();
        showMessage(data.message, 'success');
      } catch (e) {
        showMessage('Something went wrong. Please try again.', 'danger');
      }
    }

    async function updateStatus(id, status) {
      try {
        const data = await postAction({ action: 'update_status', appointment_id: id, status });
        if (!data.success) { showMessage(data.message || 'Could not update status.', 'danger'); return; }
        appointments = data.appointments || [];
        filterRows();
        showMessage(data.message, 'success');
      } catch (e) {
        showMessage('Something went wrong. Please try again.', 'danger');
      }
    }

    async function viewAppointment(id) {
      try {
        const data = await postAction({ action: 'view', appointment_id: id });
        if (!data.success) { showMessage(data.message || 'Unable to load details.', 'danger'); return; }
        const a = data.appointment;
        document.getElementById('detailPatient').textContent = a.patient;
        document.getElementById('detailContact').textContent = a.contact || 'N/A';
        document.getElementById('detailEmail').textContent = a.email || 'N/A';
        document.getElementById('detailDate').textContent = a.date;
        document.getElementById('detailTime').textContent = a.time;
        document.getElementById('detailStatus').textContent = a.status;
        document.getElementById('detailReason').textContent = a.reason || 'N/A';
        new bootstrap.Modal(document.getElementById('appointmentDetailsModal')).show();
      } catch (e) {
        showMessage('Unable to load details.', 'danger');
      }
    }

    document.getElementById('filterBtn').addEventListener('click', filterRows);
    document.getElementById('q').addEventListener('input', filterRows);
    document.getElementById('statusFilter').addEventListener('change', filterRows);
    document.getElementById('dateFilter').addEventListener('change', filterRows);

    renderAppointments(appointments);
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
