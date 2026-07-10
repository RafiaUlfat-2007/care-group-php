<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$doctors = [];
$result = $conn->query('SELECT doctor_id, full_name, email, phone, city, specialization, experience_years FROM doctors ORDER BY full_name ASC');
if ($result) {
    $doctors = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'doctors';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Manage Doctors</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Manage Doctors</h2>
      <p>View, edit and delete doctor profiles using the same system theme.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card" style="margin-bottom:1rem; padding:1.5rem;">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem;">
            <div>
              <h3 style="margin:0 0 0.5rem 0; font-size:1.5rem;">Doctors</h3>
              <p style="margin:0; color:var(--text-muted); font-size:0.95rem;">All registered doctors in the system.</p>
            </div>
            <a class="btn" href="add_doctor.php" style="white-space:nowrap; margin-top:0.25rem;">Add Doctor</a>
          </div>
        </div>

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
                  <th>City</th>
                  <th>Specialization</th>
                  <th>Experience</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($doctors) === 0): ?>
                  <tr><td colspan="8" style="text-align:center; padding:2rem; color:var(--text-muted);">No doctors found.</td></tr>
                <?php else: ?>
                  <?php foreach ($doctors as $doc): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($doc['doctor_id']); ?></td>
                      <td><?php echo htmlspecialchars($doc['full_name']); ?></td>
                      <td><?php echo htmlspecialchars($doc['email']); ?></td>
                      <td><?php echo htmlspecialchars($doc['phone']); ?></td>
                      <td><?php echo htmlspecialchars($doc['city']); ?></td>
                      <td><?php echo htmlspecialchars($doc['specialization']); ?></td>
                      <td><?php echo htmlspecialchars($doc['experience_years']); ?> yrs</td>
                      <td>
                        <div class="table-actions">
                          <a class="btn btn-sm btn-compact btn-secondary" href="doctor_view.php?id=<?php echo htmlspecialchars($doc['doctor_id']); ?>">View</a>
                          <a class="btn btn-sm btn-compact btn-secondary" href="edit_doctor.php?id=<?php echo htmlspecialchars($doc['doctor_id']); ?>">Edit</a>
                          <a class="btn btn-sm btn-compact btn-secondary" href="delete_doctor.php?id=<?php echo htmlspecialchars($doc['doctor_id']); ?>" onclick="return confirm('Delete this doctor?');">Delete</a>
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
