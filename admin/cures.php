<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$cures = [];
$result = $conn->query('SELECT cure_id, name, created_at FROM cures ORDER BY created_at DESC');
if ($result) {
    $cures = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'cures';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Manage Cures</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Cures</h2>
      <p>Manage treatment and medicine guidance for public articles.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card" style="margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
          <div>
            <h3 style="margin:0;">Treatment Records</h3>
            <p style="margin:0;color:var(--text-muted);">Create and update cure content used in public health guidance.</p>
          </div>
          <a class="btn" href="add_cure.php">Add Cure</a>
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
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($cures) === 0): ?>
                  <tr><td colspan="4" style="text-align:center; padding:2rem; color:var(--text-muted);">No cures found.</td></tr>
                <?php else: ?>
                  <?php foreach ($cures as $item): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($item['cure_id']); ?></td>
                      <td><?php echo htmlspecialchars($item['name']); ?></td>
                      <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($item['created_at']))); ?></td>
                      <td>
                        <a class="btn btn-sm btn-compact btn-secondary" href="edit_cure.php?id=<?php echo htmlspecialchars($item['cure_id']); ?>">Edit</a>
                        <a class="btn btn-sm btn-compact btn-secondary" href="delete_cure.php?id=<?php echo htmlspecialchars($item['cure_id']); ?>" onclick="return confirm('Delete this cure record?');">Delete</a>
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
