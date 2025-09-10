<?php
require '../includes/config.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../dashboard.php');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $conn->real_escape_string($_POST['nama']);
  $jab = $conn->real_escape_string($_POST['jabatan']);
  $photo = 'assets/img/avatar.png';
  $conn->query("INSERT INTO pegawai (nama,jabatan,photo) VALUES ('$nama','$jab','$photo')");
  header('Location: ../dashboard.php');
  exit;
}
include '../includes/header.php';
?>
<div class="card p-3">
  <h4>Tambah Pegawai</h4>
  <form method="post">
    <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" required></div>
    <div class="mb-3"><label>Jabatan</label><input name="jabatan" class="form-control"></div>
    <div class="mb-3">
      <label>Foto</label>
      <input type="file" name="photo" class="form-control">
    </div>
    <div class="mb-3">
      <label>Catatan</label>
      <textarea name="catatan" class="form-control"></textarea>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="../dashboard.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
?>