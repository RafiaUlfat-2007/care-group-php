<?php
require_once __DIR__ . '/config.php';
require_doctor_login();

$conn = get_db_connection();
$doctorId = (int)$_SESSION['doctor_id'];

$DAY_ORDER = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'update') {
        $schedule_id = isset($_POST['schedule_id']) ? (int)$_POST['schedule_id'] : 0;
        $day         = $_POST['day_of_week'] ?? '';
        $start       = trim($_POST['start_time'] ?? '');
        $end         = trim($_POST['end_time'] ?? '');
        $duration    = isset($_POST['slot_duration_minutes']) ? (int)$_POST['slot_duration_minutes'] : 30;
        $isActive    = isset($_POST['is_active']) ? 1 : 0;

        $err = '';
        if (!in_array($day, $DAY_ORDER, true)) $err = 'Please choose a valid day.';
        elseif ($start === '' || $end === '') $err = 'Start and end time are required.';
        elseif (strtotime($end) <= strtotime($start)) $err = 'End time must be after start time.';
        elseif ($duration < 5 || $duration > 240) $err = 'Slot duration must be between 5 and 240 minutes.';

        if ($err === '') {
            if ($action === 'add') {
                $stmt = $conn->prepare('INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration_minutes, is_active) VALUES (?,?,?,?,?,?)');
                $stmt->bind_param('isssii', $doctorId, $day, $start, $end, $duration, $isActive);
                $stmt->execute();
                $stmt->close();
                flash('availability_success', 'Time slot added.');
            } else {
                $stmt = $conn->prepare('UPDATE doctor_schedules SET day_of_week=?, start_time=?, end_time=?, slot_duration_minutes=?, is_active=? WHERE schedule_id=? AND doctor_id=?');
                $stmt->bind_param('sssiiii', $day, $start, $end, $duration, $isActive, $schedule_id, $doctorId);
                $stmt->execute();
                $stmt->close();
                flash('availability_success', 'Time slot updated.');
            }
        } else {
            flash('availability_error', $err);
        }
    } elseif ($action === 'delete') {
        $schedule_id = isset($_POST['schedule_id']) ? (int)$_POST['schedule_id'] : 0;
        $stmt = $conn->prepare('DELETE FROM doctor_schedules WHERE schedule_id=? AND doctor_id=?');
        $stmt->bind_param('ii', $schedule_id, $doctorId);
        $stmt->execute();
        $stmt->close();
        flash('availability_success', 'Time slot deleted.');
    }

    header('Location: availability.php');
    exit();
}

$doctor = current_doctor($conn);
if (!$doctor) { header('Location: login.php'); exit(); }

$stmt = $conn->prepare("SELECT * FROM doctor_schedules WHERE doctor_id = ?
    ORDER BY FIELD(day_of_week,'Mon','Tue','Wed','Thu','Fri','Sat','Sun'), start_time");
$stmt->bind_param('i', $doctorId);
$stmt->execute();
$schedules = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$successMsg = flash('availability_success');
$errorMsg   = flash('availability_error');
$__active = 'availability';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>CARE Group | Manage Availability</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
  <style>
    .table-theme { color: var(--text) !important; background: transparent !important; }
    .table-theme thead th { color: var(--text) !important; border-bottom: 1px solid rgba(255,255,255,0.06) !important; background: transparent !important; }
    .table-theme tbody tr td { border-top: 1px solid rgba(255,255,255,0.03) !important; background: transparent !important; color: var(--text) !important; }
    .btn-compact { padding: 0.35rem 0.6rem; font-size: 0.85rem; border-radius: 10px; }
    .doctor-action-cell {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
      align-items: flex-start;
      width: min(14rem, 100%);
      white-space: normal;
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
      box-sizing: border-box;
      margin: 0;
    }
    .doctor-action-cell button:hover,
    .doctor-action-cell .btn-secondary:hover {
      background: var(--primary-50);
      border-color: var(--primary);
      transform: translateY(0);
    }
    .doctor-action-cell form {
      width: 100%;
      display: block;
      margin: 0;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container section">
    <div class="section-title"><h2>Manage Availability</h2><p>Create the weekly time slots patients can book you for.</p></div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>

      <section>
        <?php if ($successMsg): ?><div class="alert alert-success"><?php echo e($successMsg); ?></div><?php endif; ?>
        <?php if ($errorMsg): ?><div class="alert alert-danger"><?php echo e($errorMsg); ?></div><?php endif; ?>

        <div class="card" style="margin-bottom:1.25rem;">
          <h4 id="slotFormTitle" style="margin-top:0;">Add a New Time Slot</h4>
          <form method="post" id="slotForm" class="form-grid">
            <input type="hidden" name="action" id="slotAction" value="add">
            <input type="hidden" name="schedule_id" id="slotId" value="">

            <div class="form-field"><label>Day</label>
              <select name="day_of_week" id="slotDay" required>
                <?php foreach ($DAY_ORDER as $d): ?>
                  <option value="<?php echo $d; ?>"><?php echo e(care_day_label($d)); ?></option>
                <?php endforeach; ?>
              </select></div>
            <div class="form-field"><label>Start Time</label>
              <input type="time" name="start_time" id="slotStart" required></div>
            <div class="form-field"><label>End Time</label>
              <input type="time" name="end_time" id="slotEnd" required></div>
            <div class="form-field"><label>Slot Duration (minutes)</label>
              <select name="slot_duration_minutes" id="slotDuration">
                <?php foreach ([15,20,30,45,60] as $m): ?>
                  <option value="<?php echo $m; ?>"<?php echo $m===30?' selected':''; ?>><?php echo $m; ?> minutes</option>
                <?php endforeach; ?>
              </select></div>
            <div class="form-field" style="align-self:end;">
              <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                <input type="checkbox" name="is_active" id="slotActive" checked style="width:1.1rem;height:1.1rem;">
                Active (bookable by patients)
              </label>
            </div>

            <div class="form-field full-width" style="display:flex; gap:0.6rem;">
              <button type="submit" class="btn" id="slotSubmitBtn">Add Time Slot</button>
              <button type="button" class="btn-secondary" id="slotCancelBtn" style="display:none;" onclick="resetSlotForm()">Cancel Edit</button>
            </div>
          </form>
        </div>

        <div class="card">
          <h4 style="margin-top:0;">Your Weekly Schedule</h4>
          <?php if (empty($schedules)): ?>
            <p style="color:var(--text-muted);">You haven't added any availability yet. Add a time slot above so patients can book you.</p>
          <?php else: ?>
            <div style="overflow:auto;">
              <table class="table table-theme">
                <thead><tr><th>Day</th><th>Start</th><th>End</th><th>Slot Length</th><th>Status</th><th class="actions-col">Action</th></tr></thead>
                <tbody>
                  <?php foreach ($schedules as $s): ?>
                    <tr>
                      <td><?php echo e(care_day_label($s['day_of_week'])); ?></td>
                      <td><?php echo e(date('h:i A', strtotime($s['start_time']))); ?></td>
                      <td><?php echo e(date('h:i A', strtotime($s['end_time']))); ?></td>
                      <td><?php echo (int)$s['slot_duration_minutes']; ?> min</td>
                      <td><span class="span-pill" style="<?php echo $s['is_active'] ? '' : 'background:rgba(244,63,94,0.12);color:#f43f5e;border-color:rgba(244,63,94,0.3);'; ?>"><?php echo $s['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                      <td class="doctor-action-cell">
                        <button type="button" class="btn-secondary btn-compact"
                          onclick="editSlot('<?php echo (int)$s['schedule_id']; ?>','<?php echo e($s['day_of_week']); ?>','<?php echo e(substr($s['start_time'],0,5)); ?>','<?php echo e(substr($s['end_time'],0,5)); ?>','<?php echo (int)$s['slot_duration_minutes']; ?>','<?php echo $s['is_active'] ? '1':'0'; ?>')">Edit</button>
                        <form method="post" onsubmit="return confirm('Delete this time slot?');" style="display:inline;">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="schedule_id" value="<?php echo (int)$s['schedule_id']; ?>">
                          <button type="submit" class="btn-secondary btn-compact">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script>
    function editSlot(id, day, start, end, duration, active) {
      document.getElementById('slotFormTitle').textContent = 'Edit Time Slot';
      document.getElementById('slotAction').value = 'update';
      document.getElementById('slotId').value = id;
      document.getElementById('slotDay').value = day;
      document.getElementById('slotStart').value = start;
      document.getElementById('slotEnd').value = end;
      document.getElementById('slotDuration').value = duration;
      document.getElementById('slotActive').checked = (active === '1');
      document.getElementById('slotSubmitBtn').textContent = 'Update Time Slot';
      document.getElementById('slotCancelBtn').style.display = 'inline-block';
      document.getElementById('slotForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    function resetSlotForm() {
      document.getElementById('slotFormTitle').textContent = 'Add a New Time Slot';
      document.getElementById('slotAction').value = 'add';
      document.getElementById('slotId').value = '';
      document.getElementById('slotForm').reset();
      document.getElementById('slotSubmitBtn').textContent = 'Add Time Slot';
      document.getElementById('slotCancelBtn').style.display = 'none';
    }
  </script>
</body>
</html>
