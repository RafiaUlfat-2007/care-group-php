<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit();
}

$patient_id = $_SESSION['patient_id'];
$conn = get_db_connection();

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

$__active = 'appointments';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'cancel') {
        $appointment_id = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : 0;

        if ($appointment_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid appointment selected.']);
            exit();
        }

        $check_sql = "SELECT status FROM appointments WHERE appointment_id = ? AND patient_id = ? LIMIT 1";
        $check_stmt = $conn->prepare($check_sql);
        if (!$check_stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
            exit();
        }

        $check_stmt->bind_param('ii', $appointment_id, $patient_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $appointment = $check_result ? $check_result->fetch_assoc() : null;
        $check_stmt->close();

        if (!$appointment) {
            echo json_encode(['success' => false, 'message' => 'Appointment not found.']);
            exit();
        }

        if (!in_array($appointment['status'], ['Pending', 'Confirmed', 'Accepted'], true)) {
            echo json_encode(['success' => false, 'message' => 'Only Pending, Confirmed or Accepted appointments can be cancelled.']);
            exit();
        }

        $update_sql = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ? AND patient_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        if (!$update_stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
            exit();
        }

        $update_stmt->bind_param('ii', $appointment_id, $patient_id);
        if (!$update_stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Unable to cancel appointment.']);
            $update_stmt->close();
            exit();
        }
        $update_stmt->close();

        // Fetch updated appointment list after cancellation
        $refresh_query = "SELECT 
            a.appointment_id AS id,
            d.full_name AS doctor,
            d.specialization,
            a.appointment_date AS date,
            TIME_FORMAT(a.appointment_time, '%h:%i %p') AS time,
            a.status
        FROM appointments a
        INNER JOIN doctors d ON a.doctor_id = d.doctor_id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $refresh_stmt = $conn->prepare($refresh_query);
        $refresh_stmt->bind_param('i', $patient_id);
        $refresh_stmt->execute();
        $refresh_result = $refresh_stmt->get_result();
        $updated_appointments = $refresh_result ? $refresh_result->fetch_all(MYSQLI_ASSOC) : [];
        $refresh_stmt->close();

        echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully.', 'appointments' => $updated_appointments]);
        exit();
    }

    if ($action === 'view') {
        $appointment_id = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : 0;
        if ($appointment_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid appointment selected.']);
            exit();
        }

        $detail_sql = "SELECT 
            a.appointment_id AS id,
            d.full_name AS doctor,
            d.specialization,
            a.appointment_date AS date,
            TIME_FORMAT(a.appointment_time, '%h:%i %p') AS time,
            a.status,
            a.reason_for_visit AS reason
        FROM appointments a
        INNER JOIN doctors d ON a.doctor_id = d.doctor_id
        WHERE a.appointment_id = ? AND a.patient_id = ?
        LIMIT 1";
        $detail_stmt = $conn->prepare($detail_sql);
        if (!$detail_stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error.']);
            exit();
        }

        $detail_stmt->bind_param('ii', $appointment_id, $patient_id);
        $detail_stmt->execute();
        $detail_result = $detail_stmt->get_result();
        $appointment = $detail_result ? $detail_result->fetch_assoc() : null;
        $detail_stmt->close();

        if (!$appointment) {
            echo json_encode(['success' => false, 'message' => 'Appointment not found.']);
            exit();
        }

        echo json_encode(['success' => true, 'appointment' => $appointment]);
        exit();
    }
}

$appointments = [];
$appointment_count = 0;

$query = "SELECT 
    a.appointment_id AS id,
    d.full_name AS doctor,
    d.specialization,
    a.appointment_date AS date,
    TIME_FORMAT(a.appointment_time, '%h:%i %p') AS time,
    a.status
FROM appointments a
INNER JOIN doctors d ON a.doctor_id = d.doctor_id
WHERE a.patient_id = ?
ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $conn->prepare($query);
if ($stmt) {
    $stmt->bind_param('i', $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        $appointments = $result->fetch_all(MYSQLI_ASSOC);
        $appointment_count = count($appointments);
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Medical Services | My Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
  <!-- Page-specific theme overrides to match site dark theme -->
  <style>
    /* Make Bootstrap table follow the site's dark surface and text colors */
    .table-theme {
      color: var(--text) !important;
      background: transparent !important;
    }
    .table-theme thead th {
      color: var(--text) !important;
      border-bottom: 1px solid rgba(255,255,255,0.06) !important;
      background: transparent !important;
    }
    .table-theme tbody tr td {
      border-top: 1px solid rgba(255,255,255,0.03) !important;
      background: transparent !important;
      color: var(--text) !important; /* force white text in cells */
    }
    .table-theme thead th, .table-theme td, .table-theme th { color: var(--text) !important; }
    /* Ensure pill badges inside table use readable text unless overridden */
    .table-theme .span-pill { color: var(--text) !important; }
    /* Compact button sizing to match theme */
    .btn-compact {
      padding: 0.35rem 0.6rem;
      font-size: 0.85rem;
      border-radius: 10px;
    }
    .patient-action-cell {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      align-items: center;
    }
    .patient-action-cell .btn {
      flex: 1 1 10rem;
      min-width: 10rem;
      border: 1px solid var(--primary-500);
      background: var(--surface);
      color: var(--primary) !important;
      box-shadow: none;
      padding: 0.45rem 0.9rem;
      border-radius: 10px;
      transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }
    .patient-action-cell .btn:hover {
      background: var(--primary-50);
      border-color: var(--primary);
      transform: translateY(0);
    }
    .modal-footer .btn-secondary {
      width: 100%;
      border: 1px solid var(--primary-500);
      background: var(--surface);
      color: var(--primary) !important;
    }
    .modal-footer .btn-secondary:hover {
      background: var(--primary-50);
      border-color: var(--primary);
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title"><h2>My Appointments</h2><p>Search, filter and manage your appointments.</p></div>

    <div class="layout-two-col">
      <?php include 'includes/patient_sidebar.php'; ?>

      <section>
        <div style="margin-bottom:1rem; color:var(--text-muted);">
          <strong>Debug:</strong> current logged-in patient_id = <?php echo htmlspecialchars($patient_id); ?>, total appointments found = <?php echo htmlspecialchars($appointment_count); ?>
        </div>

        <div id="pageMessage"></div>

        <div class="card">
      <!-- Search & filters -->
      <div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
        <input id="q" class="search-input" placeholder="Search by doctor or date..." />
        <select id="statusFilter">
  <option value="all">All Statuses</option>
  <option value="pending">Pending</option>
  <option value="confirmed">Confirmed</option>
  <option value="accepted">Accepted</option>
  <option value="completed">Completed</option>
  <option value="cancelled">Cancelled</option>
  <option value="rejected">Rejected</option>
</select>
        <input id="dateFilter" type="date" />
        <button id="filterBtn" class="btn" onclick="filterRows()">Filter</button>
      </div>

      <!-- Appointments table -->
      <div style="overflow:auto; margin-top:1rem;">
        <table class="table table-theme">
          <thead><tr><th>Appointment ID</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr></thead>
          <tbody id="appointmentsList">
            <?php if ($appointment_count > 0): ?>
              <?php foreach ($appointments as $item): ?>
                <?php $canCancel = in_array($item['status'], ['Pending', 'Confirmed', 'Accepted'], true); ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['id']); ?></td>
                  <td><?php echo htmlspecialchars($item['doctor']); ?></td>
                  <td><?php echo htmlspecialchars($item['specialization']); ?></td>
                  <td><?php echo htmlspecialchars($item['date']); ?></td>
                  <td><?php echo htmlspecialchars(date('h:i A', strtotime($item['time']))); ?></td>
                  <td><span class="badge-pill badge-<?php echo strtolower(htmlspecialchars($item['status'])); ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
                  <td class="patient-action-cell">
                    <button class="btn btn-secondary btn-sm btn-compact" onclick="viewAppointment('<?php echo htmlspecialchars($item['id']); ?>')">View</button>
                    <button class="btn btn-secondary btn-sm btn-compact" <?php echo $canCancel ? '' : 'disabled style="opacity:0.5;cursor:not-allowed;"'; ?> onclick="cancelAppointment('<?php echo htmlspecialchars($item['id']); ?>')">Cancel</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="modal fade" id="appointmentDetailsModal" tabindex="-1" aria-labelledby="appointmentDetailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="appointmentDetailsModalLabel">Appointment Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <dl class="row">
              <dt class="col-5">Appointment ID</dt><dd class="col-7" id="detailAppointmentId"></dd>
              <dt class="col-5">Doctor Name</dt><dd class="col-7" id="detailDoctor"></dd>
              <dt class="col-5">Specialization</dt><dd class="col-7" id="detailSpecialization"></dd>
              <dt class="col-5">Appointment Date</dt><dd class="col-7" id="detailDate"></dd>
              <dt class="col-5">Appointment Time</dt><dd class="col-7" id="detailTime"></dd>
              <dt class="col-5">Status</dt><dd class="col-7" id="detailStatus"></dd>
              <dt class="col-5">Reason for Visit</dt><dd class="col-7" id="detailReason"></dd>
            </dl>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
      </section>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>

  <script>
    let appointments = <?php echo json_encode($appointments, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    const loggedPatientId = <?php echo json_encode($patient_id); ?>;
    const appointmentCount = <?php echo json_encode($appointment_count); ?>;

    console.debug('Logged-in patient_id:', loggedPatientId);
    console.debug('Total appointments found for patient:', appointmentCount);

    function renderAppointments(list) {
      const tbody = document.getElementById('appointmentsList');
      if (!list || list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding:2rem; color:var(--text-muted);">No appointments found.</td></tr>`;
        return;
      }
      tbody.innerHTML = list.map(item => {
        const canCancel = item.status === 'Pending' || item.status === 'Confirmed' || item.status === 'Accepted';
        const cancelButton = canCancel
          ? `<button class="btn btn-secondary btn-sm btn-compact" onclick="cancelAppointment('${item.id}')">Cancel</button>`
          : `<button class="btn btn-secondary btn-sm btn-compact" disabled style="opacity:0.5;cursor:not-allowed;">Cancel</button>`;

        return `
        <tr>
          <td>${item.id}</td>
          <td>${item.doctor}</td>
          <td>${item.specialization}</td>
          <td>${item.date}</td>
          <td>${item.time}</td>
          <td><span class="badge-pill badge-${item.status.toLowerCase()}">${item.status}</span></td>
          <td class="patient-action-cell">
            <button class="btn btn-secondary btn-sm btn-compact" onclick="viewAppointment('${item.id}')">View</button>
            ${cancelButton}
          </td>
        </tr>
      `;
      }).join('');
    }

    function filterRows() {
      const q = document.getElementById('q').value.toLowerCase();
      const status = document.getElementById('statusFilter').value;
      const date = document.getElementById('dateFilter').value;
      const filtered = appointments.filter(item => {
        const text = `${item.id} ${item.doctor} ${item.specialization} ${item.date} ${item.time} ${item.status}`.toLowerCase();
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

    async function cancelAppointment(id) {
      if (!confirm('Are you sure you want to cancel this appointment?')) return;

      try {
        const formData = new FormData();
        formData.append('action', 'cancel');
        formData.append('appointment_id', id);

        const res = await fetch(window.location.href, {
          method: 'POST',
          body: formData,
        });

        const data = await res.json();
        if (!data.success) {
          showMessage(data.message || 'Unable to cancel appointment.', 'danger');
          return;
        }

        appointments = data.appointments || [];
        renderAppointments(appointments);
        showMessage(data.message || 'Appointment cancelled successfully.', 'success');
      } catch (error) {
        console.error('Cancel failed', error);
        showMessage('Unable to cancel appointment.', 'danger');
      }
    }

    async function viewAppointment(id) {
      try {
        const formData = new FormData();
        formData.append('action', 'view');
        formData.append('appointment_id', id);

        const res = await fetch(window.location.href, {
          method: 'POST',
          body: formData,
        });

        const data = await res.json();
        if (!data.success) {
          showMessage(data.message || 'Unable to load appointment details.', 'danger');
          return;
        }

        const appointment = data.appointment;
        document.getElementById('detailAppointmentId').textContent = appointment.id;
        document.getElementById('detailDoctor').textContent = appointment.doctor;
        document.getElementById('detailSpecialization').textContent = appointment.specialization;
        document.getElementById('detailDate').textContent = appointment.date;
        document.getElementById('detailTime').textContent = appointment.time;
        document.getElementById('detailStatus').textContent = appointment.status;
        document.getElementById('detailReason').textContent = appointment.reason || 'N/A';

        const modal = new bootstrap.Modal(document.getElementById('appointmentDetailsModal'));
        modal.show();
      } catch (error) {
        console.error('View failed', error);
        showMessage('Unable to load appointment details.', 'danger');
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
