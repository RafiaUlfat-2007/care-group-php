<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: cities.php?error=' . urlencode('Invalid city selected.'));
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT city_id, name, is_active FROM cities WHERE city_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$city = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$city) {
    header('Location: cities.php?error=' . urlencode('City not found.'));
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $status = isset($_POST['status']) && $_POST['status'] === '1' ? 1 : 0;

    if ($name === '') {
        $error = 'City name is required.';
    } else {
        $update = $conn->prepare('UPDATE cities SET name = ?, is_active = ? WHERE city_id = ?');
        $update->bind_param('sii', $name, $status, $id);
        if ($update->execute()) {
            $update->close();
            header('Location: cities.php?success=' . urlencode('City updated successfully.'));
            exit();
        }
        $error = 'Unable to update city. The name may be already used.';
        $update->close();
    }
}
$__active = 'cities';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Edit City</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit City</h2>
      <p>Update city details using the existing admin theme.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <div class="card">
          <form class="form-grid" method="post" action="edit_city.php?id=<?php echo htmlspecialchars($id); ?>">
            <div class="form-field full-width">
              <label for="name">City Name</label>
              <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $city['name']); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="status">Status</label>
              <select id="status" name="status">
                <option value="1" <?php echo (($city['is_active'] ?? 0) == 1) ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?php echo (($city['is_active'] ?? 0) == 0) ? 'selected' : ''; ?>>Inactive</option>
              </select>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save Changes</button>
              <a class="btn btn-secondary" href="cities.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
