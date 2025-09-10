<?php 
require '../includes/config.php';
session_start();
if(!isset($_SESSION['user'])) header('Location: ../login.php');
$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM pegawai WHERE id=$id");
if(!$res || $res->num_rows==0){ header('Location: ../dashboard.php'); exit; }
$row = $res->fetch_assoc();
include '../includes/header.php';

// base path otomatis
$base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
$photoPath = !empty($row['photo']) ? $base . '/' . $row['photo'] : $base . '/assets/img/avatar.png';
?>
<div class="card p-3">
  <div class="d-flex gap-3">
    <img src="<?= htmlspecialchars($photoPath) ?>" class="avatar" alt="Foto Pegawai">
    <div>
      <h4><?= htmlspecialchars($row['nama']) ?></h4>
      <div class="text-muted"><?= htmlspecialchars($row['jabatan']) ?></div>
      <p>ID: <?= sprintf('ID-%05d',$row['id']) ?></p>
      <p>Catatan: <?= nl2br(htmlspecialchars($row['catatan'])) ?></p>
      <a href="../dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
