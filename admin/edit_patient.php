<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    flash('error', 'Invalid patient selected.');
    header('Location: patients.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT patient_id, full_name, email, phone, address FROM patients WHERE patient_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$patient) {
    flash('error', 'Patient not found.');
    header('Location: patients.php');
    exit();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($full_name === '' || $email === '' || $phone === '' || $address === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide a valid email address.';
    } else {
        $stmt = $conn->prepare('UPDATE patients SET full_name = ?, email = ?, phone = ?, address = ? WHERE patient_id = ?');
        $stmt->bind_param('ssssi', $full_name, $email, $phone, $address, $id);
        if ($stmt->execute()) {
            $stmt->close();
            flash('success', 'Patient updated successfully.');
            header('Location: patients.php');
            exit();
        }
        $error = 'Unable to update patient. Email may already exist.';
        $stmt->close();
    }
}
$__active = 'patients';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Edit Patient</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit Patient</h2>
      <p>Update patient profile details using the existing admin UI.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <div class="card">
          <form class="form-grid" method="post" action="edit_patient.php?id=<?php echo htmlspecialchars($id); ?>">
            <div class="form-field">
              <label for="full_name">Name</label>
              <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? $patient['full_name']); ?>" required>
            </div>
            <div class="form-field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $patient['email']); ?>" required>
            </div>
            <div class="form-field">
              <label for="phone">Phone</label>
              <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? $patient['phone']); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="address">Address</label>
              <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($_POST['address'] ?? $patient['address']); ?>" required>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save Changes</button>
              <a class="btn btn-secondary" href="patients.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
