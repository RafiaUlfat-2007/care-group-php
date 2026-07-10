<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$patients = [];
$result = $conn->query('SELECT patient_id, full_name, email, phone, address FROM patients ORDER BY full_name ASC');
if ($result) {
    $patients = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'patients';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Manage Patients</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Manage Patients</h2>
      <p>View, edit, delete and inspect patient details with the existing admin layout.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($msg = flash('success')): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
        <?php elseif ($msg = flash('error')): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>

        <div class="card">
          <div style="overflow:auto;">
            <table class="table table-theme">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Address</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($patients) === 0): ?>
                  <tr><td colspan="6" style="text-align:center; padding:2rem; color:var(--text-muted);">No patients found.</td></tr>
                <?php else: ?>
                  <?php foreach ($patients as $patient): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($patient['patient_id']); ?></td>
                      <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                      <td><?php echo htmlspecialchars($patient['email']); ?></td>
                      <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                      <td><?php echo htmlspecialchars($patient['address']); ?></td>
                      <td>
                        <div class="table-actions">
                          <a class="btn btn-sm btn-compact btn-secondary" href="patient_view.php?id=<?php echo htmlspecialchars($patient['patient_id']); ?>">View</a>
                          <a class="btn btn-sm btn-compact btn-secondary" href="edit_patient.php?id=<?php echo htmlspecialchars($patient['patient_id']); ?>">Edit</a>
                          <a class="btn btn-sm btn-compact btn-secondary" href="delete_patient.php?id=<?php echo htmlspecialchars($patient['patient_id']); ?>" onclick="return confirm('Delete this patient?');">Delete</a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
