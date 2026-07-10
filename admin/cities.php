<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$cities = [];
$result = $conn->query('SELECT city_id, name, is_active FROM cities ORDER BY name ASC');
if ($result) {
    $cities = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'cities';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Manage Cities</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Manage Cities</h2>
      <p>View, edit and delete cities in the system.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card" style="margin-bottom:1rem; padding:1.5rem;">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem;">
            <div>
              <h3 style="margin:0 0 0.5rem 0; font-size:1.5rem;">City records</h3>
              <p style="margin:0; color:var(--text-muted); font-size:0.95rem;">Add and manage available cities for doctors and patients.</p>
            </div>
            <a class="btn" href="add_city.php" style="white-space:nowrap; margin-top:0.25rem;">Add City</a>
          </div>
        </div>

        <?php if (!empty($_GET['success'])): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['error'])): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="card">
          <div style="overflow:auto;">
            <table class="table table-theme">
              <thead>
                <tr>
                  <th>#</th>
                  <th>City Name</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($cities) === 0): ?>
                  <tr><td colspan="4" style="text-align:center; padding:2rem; color:var(--text-muted);">No cities found.</td></tr>
                <?php else: ?>
                  <?php foreach ($cities as $city): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($city['city_id']); ?></td>
                      <td><?php echo htmlspecialchars($city['name']); ?></td>
                      <td><span class="badge-pill badge-<?php echo $city['is_active'] ? 'confirmed' : 'cancelled'; ?>"><?php echo $city['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                      <td>
                        <a class="btn btn-sm btn-compact btn-secondary" href="edit_city.php?id=<?php echo htmlspecialchars($city['city_id']); ?>">Edit</a>
                        <a class="btn btn-sm btn-compact btn-secondary" href="delete_city.php?id=<?php echo htmlspecialchars($city['city_id']); ?>" onclick="return confirm('Delete this city?');">Delete</a>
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
