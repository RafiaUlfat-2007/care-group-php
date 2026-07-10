<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: cures.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT * FROM cures WHERE cure_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$cure = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cure) {
    header('Location: cures.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $medicines = trim($_POST['medicines'] ?? '');
    $recommendations = trim($_POST['recommendations'] ?? '');

    if ($name === '' || $medicines === '' || $recommendations === '') {
        $error = 'Name, medicines, and recommendations are required.';
    } else {
        $update = $conn->prepare('UPDATE cures SET name = ?, medicines = ?, recommendations = ? WHERE cure_id = ?');
        $update->bind_param('sssi', $name, $medicines, $recommendations, $id);
        if ($update->execute()) {
            $update->close();
            flash('success', 'Cure updated successfully.');
            header('Location: cures.php');
            exit();
        }
        $error = 'Unable to update cure record.';
        $update->close();
    }
}
$__active = 'cures';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Edit Cure</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit Cure</h2>
      <p>Modify medicine and treatment guidance in the admin interface.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
          <form class="form-grid" method="post" action="edit_cure.php?id=<?php echo htmlspecialchars($id); ?>">
            <div class="form-field full-width">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $cure['name']); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="medicines">Medicines</label>
              <textarea id="medicines" name="medicines" rows="4" required><?php echo htmlspecialchars($_POST['medicines'] ?? $cure['medicines']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <label for="recommendations">Recommendations</label>
              <textarea id="recommendations" name="recommendations" rows="4" required><?php echo htmlspecialchars($_POST['recommendations'] ?? $cure['recommendations']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save Changes</button>
              <a class="btn btn-secondary" href="cures.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
