<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/auth.php';
$activePage = basename($_SERVER['PHP_SELF']);
$settings = null;
$conn = get_db_connection();
$result = $conn->query('SELECT * FROM settings LIMIT 1');
if ($result) $settings = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel | <?php echo e($settings['site_name'] ?? 'CARE Group'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    body.admin-shell { background: #f3f7fb; }
    .admin-shell .admin-main { margin-left: 270px; padding: 1.5rem; min-height: 100vh; }
    .admin-shell .admin-sidebar { position: fixed; left: 0; top: 0; width: 270px; height: 100%; background: #0f172a; color: #fff; padding: 1.5rem 1rem; overflow-y: auto; z-index: 100; }
    .admin-shell .admin-sidebar .brand { display: flex; align-items: center; gap: 0.8rem; margin-bottom: 2rem; }
    .admin-shell .admin-sidebar .brand .logo-mark { width: 44px; height: 44px; display: grid; place-items: center; background: #14b8a6; border-radius: 12px; }
    .admin-shell .admin-sidebar .brand h1 { font-size: 1.1rem; margin: 0; line-height: 1.2; font-weight: 800; }
    .admin-sidebar nav a { display: flex; align-items: center; gap: 0.9rem; color: #cbd5e1; text-decoration: none; padding: 0.85rem 1rem; border-radius: 14px; margin-bottom: 0.25rem; transition: background .2s ease, color .2s ease; }
    .admin-sidebar nav a.active, .admin-sidebar nav a:hover { color: #fff; background: rgba(20, 184, 166, 0.16); }
    .admin-sidebar .sidebar-header { font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: #94a3b8; margin: 1.5rem 0 0.75rem; }
    .admin-sidebar .sidebar-footer { margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.08); font-size: 0.92rem; color: #94a3b8; }
    .admin-card-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap: 1rem; }
    .admin-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 1.35rem; box-shadow: 0 18px 48px -34px rgba(15,23,42,0.35); }
    .admin-card h3 { margin: 0 0 0.4rem; font-size: 0.95rem; color: #64748b; text-transform: uppercase; letter-spacing: .08em; }
    .admin-card .card-value { font-size: 2.15rem; font-weight: 800; color: #0f172a; }
    .admin-card .card-note { color: #64748b; margin-top: 0.8rem; font-size: 0.95rem; }
    .admin-alert { margin-bottom: 1rem; }
    .form-label { font-weight: 700; }
    .table-responsive { background: #fff; border-radius: 18px; padding: 1rem; box-shadow: 0 18px 48px -34px rgba(15,23,42,0.15); }
    .table td, .table th { vertical-align: middle; }
  </style>
</head>
<body class="admin-shell">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <main class="admin-main">
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
      <div>
        <h2 class="mb-1">Admin Dashboard</h2>
        <p class="text-muted mb-0">Manage doctors, patients, appointments and website content.</p>
      </div>
      <div class="d-flex gap-2 align-items-center">
        <span class="badge bg-success text-uppercase">Signed in as <?php echo e($_SESSION['username'] ?? 'Admin'); ?></span>
        <a href="logout.php" class="btn btn-sm btn-secondary"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
    </div>
    <?php if ($msg = admin_flash('success')): ?>
      <div class="alert alert-success admin-alert"><?php echo e($msg); ?></div>
    <?php endif; ?>
    <?php if ($msg = admin_flash('error')): ?>
      <div class="alert alert-danger admin-alert"><?php echo e($msg); ?></div>
    <?php endif; ?>
