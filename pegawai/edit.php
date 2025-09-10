<?php
require '../includes/config.php';
session_start();

// hanya admin yang bisa akses
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../dashboard.php');
  exit;
}

$id = intval($_GET['id']);
$res = $conn->query("SELECT * FROM pegawai WHERE id=$id");
if (!$res || $res->num_rows == 0) {
  header('Location: ../dashboard.php');
  exit;
}
$row = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama    = $conn->real_escape_string($_POST['nama']);
  $jab     = $conn->real_escape_string($_POST['jabatan']);
  $catatan = $conn->real_escape_string($_POST['catatan']);

  // default: pakai foto lama
  $photo = $row['photo'];

  // jika user upload foto baru
  if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    $filename = time() . "_" . basename($_FILES["photo"]["name"]);
    $target_file = $target_dir . $filename;
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
      $photo = "uploads/" . $filename; // simpan path relatif
    }
  }

  // update ke database
  $conn->query("UPDATE pegawai 
                  SET nama='$nama', jabatan='$jab', photo='$photo', catatan='$catatan' 
                  WHERE id=$id");

  header('Location: ../dashboard.php');
  exit;
}

include '../includes/header.php';
?>

<div class="card p-3">
  <h4>Ubah Pegawai</h4>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Nama</label>
      <input name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Jabatan</label>
      <input name="jabatan" class="form-control" value="<?= htmlspecialchars($row['jabatan']) ?>">
    </div>
    <div class="mb-3">
      <label>Foto</label><br>
      <?php if (!empty($row['photo'])): ?>
        <img src="../<?= htmlspecialchars($row['photo']) ?>" alt="Foto" width="120" class="mb-2"><br>
      <?php endif; ?>
      <input type="file" name="photo" class="form-control">
    </div>
    <div class="mb-3">
      <label>Catatan</label>
      <textarea name="catatan" class="form-control" rows="4"><?= htmlspecialchars($row['catatan']) ?></textarea>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="../dashboard.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include '../includes/footer.php'; ?>