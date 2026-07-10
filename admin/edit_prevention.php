<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: preventions.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT * FROM preventions WHERE prevention_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$prevention = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$prevention) {
    header('Location: preventions.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $tips = trim($_POST['tips'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');

    if ($title === '' || $tips === '' || $instructions === '') {
        $error = 'Title, tips, and instructions are required.';
    } else {
        $update = $conn->prepare('UPDATE preventions SET title = ?, tips = ?, instructions = ? WHERE prevention_id = ?');
        $update->bind_param('sssi', $title, $tips, $instructions, $id);
        if ($update->execute()) {
            $update->close();
            flash('success', 'Prevention updated successfully.');
            header('Location: preventions.php');
            exit();
        }
        $error = 'Unable to update prevention record.';
        $update->close();
    }
}
$__active = 'preventions';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Edit Prevention</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit Prevention</h2>
      <p>Update prevention guidance content in the admin panel.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
          <form class="form-grid" method="post" action="edit_prevention.php?id=<?php echo htmlspecialchars($id); ?>">
            <div class="form-field full-width">
              <label for="title">Title</label>
              <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? $prevention['title']); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="tips">Tips</label>
              <textarea id="tips" name="tips" rows="4" required><?php echo htmlspecialchars($_POST['tips'] ?? $prevention['tips']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <label for="instructions">Instructions</label>
              <textarea id="instructions" name="instructions" rows="4" required><?php echo htmlspecialchars($_POST['instructions'] ?? $prevention['instructions']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save Changes</button>
              <a class="btn btn-secondary" href="preventions.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
