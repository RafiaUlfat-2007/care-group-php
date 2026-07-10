<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $status = isset($_POST['status']) && $_POST['status'] === '1' ? 1 : 0;

    if ($name === '') {
        $error = 'City name is required.';
    } else {
        $conn = get_db_connection();
        $stmt = $conn->prepare('INSERT INTO cities (name, is_active) VALUES (?, ?)');
        $stmt->bind_param('si', $name, $status);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: cities.php?success=' . urlencode('City added successfully.'));
            exit();
        }
        $error = 'Unable to add city. It may already exist.';
        $stmt->close();
    }
}
$__active = 'add_city';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Add City</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Add City</h2>
      <p>Use the existing system design to add a new city.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
          <form class="form-grid" method="post" action="add_city.php">
            <div class="form-field full-width">
              <label for="name">City Name</label>
              <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="status">Status</label>
              <select id="status" name="status">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save City</button>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
