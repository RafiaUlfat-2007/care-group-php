<?php
require_once __DIR__ . '/config.php';
require_admin_login();
$conn = get_db_connection();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['confirm']) && $_POST['confirm'] === 'DELETE') {
        // Execute drop table
        if ($conn->query("DROP TABLE IF EXISTS `settings`") === TRUE) {
            $message = 'Settings table dropped successfully.';
        } else {
            $message = 'Error dropping settings table: ' . $conn->error;
        }
    } else {
        $message = 'Confirmation text did not match. Type DELETE to confirm.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Remove settings table</title>
  <link rel="stylesheet" href="../styles.css">
</head>
<body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<main class="container section">
  <div class="section-title"><h2>Remove Settings Table</h2><p>Use this only if you intend to permanently delete the site settings table.</p></div>
  <div class="card">
    <?php if ($message): ?>
      <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="post">
      <p>Type <strong>DELETE</strong> and press Confirm to drop the <code>settings</code> table from the database.</p>
      <input name="confirm" type="text" placeholder="Type DELETE to confirm" style="padding:.6rem;border-radius:8px;border:1px solid var(--border);width:100%;max-width:320px;">
      <div style="margin-top:.75rem;">
        <button class="btn btn-secondary" type="submit">Confirm</button>
        <a class="btn" href="dashboard.php">Cancel</a>
      </div>
    </form>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
