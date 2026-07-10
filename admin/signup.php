<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$errors = [];
$success = '';
$username = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($username === '') {
        $errors[] = 'Username is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (count($errors) === 0) {
        $conn = get_db_connection();
        $stmt = $conn->prepare('SELECT admin_id FROM admins WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = 'Username or email already exists.';
        }
        $stmt->close();

        if (count($errors) === 0) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare('INSERT INTO admins (username, email, password) VALUES (?, ?, ?)');
            $insert->bind_param('sss', $username, $email, $hash);
            if ($insert->execute()) {
                $success = 'Admin account created successfully. You can now <a href="login.php">login</a>.';
                $username = $email = '';
            } else {
                $errors[] = 'Could not create admin account. Please try again.';
            }
            $insert->close();
        }

        $conn->close();
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Admin Registration</title>
  <link rel="stylesheet" href="../styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container">
    <section class="section">
      <div class="section-title"><h2>Create an Admin Account</h2><p>Register an admin account to manage CARE Group settings and users.</p></div>

      <div class="auth-hero">
        <aside class="auth-side">
          <h2><i class="fa-solid fa-user-shield"></i> Admin Registration</h2>
          <p>Use this form to create an admin account with secure access to the CARE Group dashboard.</p>
          <ul>
            <li><i class="fa-solid fa-check"></i> Secure password hashing and validation</li>
            <li><i class="fa-solid fa-check"></i> Clean, responsive layout matching the site</li>
            <li><i class="fa-solid fa-check"></i> Built with the existing CARE theme</li>
          </ul>
        </aside>

        <div class="card">
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
              <?php endforeach; ?>
            </ul></div>
          <?php endif; ?>

          <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
          <?php endif; ?>

          <form method="post" action="signup.php" class="form-grid">
            <div class="form-field">
              <label for="adminUsername">Username</label>
              <input id="adminUsername" name="username" type="text" required value="<?php echo e($username); ?>">
            </div>

            <div class="form-field">
              <label for="adminEmail">Email</label>
              <input id="adminEmail" name="email" type="email" required value="<?php echo e($email); ?>">
            </div>

            <div class="form-field">
              <label for="adminPassword">Password</label>
              <input id="adminPassword" name="password" type="password" minlength="6" required>
            </div>

            <div class="form-field">
              <label for="adminConfirmPassword">Confirm Password</label>
              <input id="adminConfirmPassword" name="confirm_password" type="password" minlength="6" required>
            </div>

            <div class="form-field full-width">
              <button class="btn" type="submit">Create Admin Account</button>
            </div>
          </form>

          <p style="margin-top:1rem;color:var(--text-muted);">
            Already have an admin account? <a href="login.php" style="color:var(--primary);">Login here</a>.
          </p>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
