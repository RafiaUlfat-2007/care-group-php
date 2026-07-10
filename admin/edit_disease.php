<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: diseases.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT * FROM diseases WHERE disease_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$disease = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$disease) {
    header('Location: diseases.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');

    if ($name === '' || $description === '') {
        $error = 'Disease name and description are required.';
    } else {
        $photo = handle_photo_upload('image', DISEASE_UPLOAD_DIR, 'disease_', $disease['image'], $error);
        if ($photo !== false) {
            $update = $conn->prepare('UPDATE diseases SET name = ?, category = ?, description = ?, symptoms = ?, image = ? WHERE disease_id = ?');
            $update->bind_param('sssssi', $name, $category, $description, $symptoms, $photo, $id);
            if ($update->execute()) {
                $update->close();
                flash('success', 'Disease updated successfully.');
                header('Location: diseases.php');
                exit();
            }
            $error = 'Unable to update disease. The name may already exist.';
            $update->close();
        }
    }
}
$__active = 'diseases';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Edit Disease</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit Disease</h2>
      <p>Update disease details while maintaining the current admin layout.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
          <form class="form-grid" method="post" action="edit_disease.php?id=<?php echo htmlspecialchars($id); ?>" enctype="multipart/form-data">
            <div class="form-field full-width">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $disease['name']); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="category">Category</label>
              <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($_POST['category'] ?? $disease['category']); ?>">
            </div>
            <div class="form-field full-width">
              <label for="description">Description</label>
              <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($_POST['description'] ?? $disease['description']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <label for="symptoms">Symptoms</label>
              <textarea id="symptoms" name="symptoms" rows="4"><?php echo htmlspecialchars($_POST['symptoms'] ?? $disease['symptoms']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" accept="image/*">
              <?php if ($disease['image']): ?>
                <p style="margin:.5rem 0 0;color:var(--text-muted);">Current: <?php echo htmlspecialchars($disease['image']); ?></p>
              <?php endif; ?>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save Changes</button>
              <a class="btn btn-secondary" href="diseases.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
