<?php
session_start();
require_once __DIR__ . '/config/database.php';

$error = '';
$role  = $_POST['role'] ?? $_GET['role'] ?? 'patient';
if (!in_array($role, ['patient','doctor','admin'])) $role = 'patient';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $credential = trim($_POST['credential'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($credential === '' || $password === '') {
        $error = 'Please enter both username/email and password.';
    } else {
        $conn = get_db_connection();

        if ($role === 'patient') {
            $stmt = $conn->prepare('SELECT patient_id, username, password FROM patients WHERE username = ? OR email = ? LIMIT 1');
            $stmt->bind_param('ss', $credential, $credential);
            $stmt->execute();
            $stmt->bind_result($pid, $uname, $hash);
            if ($stmt->fetch() && password_verify($password, $hash)) {
                $stmt->close(); $conn->close();
                $_SESSION['patient_id'] = $pid;
                $_SESSION['username']   = $uname;
                $_SESSION['role']       = 'patient';
                header('Location: patient-dashboard.php'); exit;
            }
            $stmt->close();
            $error = 'Invalid username/email or password.';
        }
        elseif ($role === 'doctor') {
            $stmt = $conn->prepare('SELECT doctor_id, full_name, password FROM doctors WHERE email = ? OR full_name = ? LIMIT 1');
            $stmt->bind_param('ss', $credential, $credential);
            $stmt->execute();
            $stmt->bind_result($did, $dname, $hash);
            if ($stmt->fetch() && password_verify($password, $hash)) {
                $stmt->close(); $conn->close();
                $_SESSION['doctor_id']   = $did;
                $_SESSION['doctor_name'] = $dname;
                $_SESSION['role']        = 'doctor';
                header('Location: doctor/dashboard.php'); exit;
            }
            $stmt->close();
            $error = 'Invalid email/name or password.';
        }
        else { // admin
            $stmt = $conn->prepare('SELECT admin_id, username, password FROM admins WHERE username = ? OR email = ? LIMIT 1');
            $stmt->bind_param('ss', $credential, $credential);
            $stmt->execute();
            $stmt->bind_result($aid, $uname, $hash);
            if ($stmt->fetch() && password_verify($password, $hash)) {
                $stmt->close(); $conn->close();
                $_SESSION['admin_id'] = $aid;
                $_SESSION['username'] = $uname;
                $_SESSION['role']     = 'admin';
                header('Location: admin/dashboard.php'); exit;
            }
            $stmt->close();
            $error = 'Invalid admin credentials.';
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <main class="container">
    <section class="section">
      <div class="section-title"><h2>Login to CARE Group</h2><p>Select your role and securely sign in.</p></div>

      <div class="auth-hero">
        <aside class="auth-side">
          <h2><i class="fa-solid fa-heart-pulse"></i> Welcome back</h2>
          <p>Sign in to manage appointments, update your profile and stay on top of your care.</p>
          <ul>
            <li><i class="fa-solid fa-check"></i> Patient — book appointments &amp; track visits</li>
            <li><i class="fa-solid fa-check"></i> Doctor — manage your schedule &amp; patients</li>
            <li><i class="fa-solid fa-check"></i> Admin — manage cities, doctors &amp; users</li>
          </ul>
        </aside>

        <div class="card login-panel">
          <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>

          <div class="tabs">
            <button type="button" class="tab <?php echo $role==='patient'?'active':''; ?>" data-role="patient">Patient</button>
            <button type="button" class="tab <?php echo $role==='doctor' ?'active':''; ?>" data-role="doctor">Doctor</button>
            <button type="button" class="tab <?php echo $role==='admin'  ?'active':''; ?>" data-role="admin">Admin</button>
          </div>

          <form class="form-grid" method="post" action="login.php">
            <input type="hidden" name="role" id="roleInput" value="<?php echo e($role); ?>">
            <div class="form-field">
              <label for="loginEmail">Email / Username</label>
              <input id="loginEmail" name="credential" type="text" required>
            </div>
            <div class="form-field">
              <label for="loginPassword">Password</label>
              <input id="loginPassword" name="password" type="password" required>
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Login</button>
            </div>
          </form>

          <p style="margin-top:1rem;color:var(--text-muted);">
            New patient? <a href="register.php" style="color:var(--primary);">Create a patient account</a> 
            <br>
            New doctor? <a href="doctor/signup.php" style="color:var(--primary);">Create a doctor account</a>
            <br>
            New admin? <a href="admin/signup.php" style="color:var(--primary);">Create a admin account</a>
          </p>
          <p style="font-size:.82rem;color:var(--text-muted);margin-top:.4rem;">
            Demo patient: <b>rehman@caregroup.pk</b> / <b>123456</b> 
            <br>
            Demo doctor: <b>usama@caregroup.pk</b> / <b>123456</b>
            <br>
            Demo admin: <b>adam.admin@caregroup.pk</b> / <b>123456</b>
          </p>
        </div>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
  <script>
    document.querySelectorAll('.login-panel .tab').forEach(tab => {
      tab.addEventListener('click', function () {
        document.querySelectorAll('.login-panel .tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('roleInput').value = this.dataset.role;
      });
    });
  </script>
</body>
</html>
