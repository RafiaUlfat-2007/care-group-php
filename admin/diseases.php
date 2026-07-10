<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$diseases = [];
$result = $conn->query('SELECT disease_id, name, category, created_at FROM diseases ORDER BY created_at DESC');
if ($result) {
    $diseases = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'diseases';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Manage Diseases</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Diseases</h2>
      <p>Manage disease records with symptoms, category, and images.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card" style="margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
          <div>
            <h3 style="margin:0;">Disease Library</h3>
            <p style="margin:0;color:var(--text-muted);">Add or update condition details for the public health guide.</p>
          </div>
          <a class="btn" href="add_disease.php">Add Disease</a>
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
                  <th>Category</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($diseases) === 0): ?>
                  <tr><td colspan="5" style="text-align:center; padding:2rem; color:var(--text-muted);">No diseases found.</td></tr>
                <?php else: ?>
                  <?php foreach ($diseases as $d): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($d['disease_id']); ?></td>
                      <td><?php echo htmlspecialchars($d['name']); ?></td>
                      <td><?php echo htmlspecialchars($d['category'] ?: 'General'); ?></td>
                      <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($d['created_at']))); ?></td>
                      <td>
                        <a class="btn btn-sm btn-compact btn-secondary" href="edit_disease.php?id=<?php echo htmlspecialchars($d['disease_id']); ?>">Edit</a>
                        <a class="btn btn-sm btn-compact btn-secondary" href="delete_disease.php?id=<?php echo htmlspecialchars($d['disease_id']); ?>" onclick="return confirm('Delete this disease record?');">Delete</a>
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
