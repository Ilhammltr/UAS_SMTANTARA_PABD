<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// otomatis cari base URL (nama folder project di htdocs)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD Pegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f6f7fb;
    }

    .topbar {
      background: #3b55b3;
      color: #fff;
      padding: 10px 16px;
    }

    .card-pegawai {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(50, 50, 93, 0.07);
    }

    .avatar {
      width: 64px;
      height: 64px;
      object-fit: cover;
      border-radius: 8px;
    }

    .btn-sm-rounded {
      border-radius: 20px;
      padding-left: 12px;
      padding-right: 12px;
    }
  </style>
</head>

<body>
  <div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
      <div>
        <strong>Aplikasi PEGAWAI</strong> Tugas UAS PABD 
      </div>
      <div>
        <?php if (isset($_SESSION['user'])): ?>
          <span>Halo, <?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
          <a href="<?= $base ?>/dashboard.php" class="btn btn-outline-light btn-sm me-2">🏠 Beranda</a>
          <a href="<?= $base ?>/logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="<?= $base ?>/login.php" class="btn btn-sm btn-light">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="container my-4">