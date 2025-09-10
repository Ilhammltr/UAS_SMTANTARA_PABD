
<?php
require 'includes/config.php';
session_start();
if(!isset($_SESSION['user'])) header('Location: login.php');
include 'includes/header.php';

// paging simple
$page = isset($_GET['page'])?max(1,intval($_GET['page'])):1;
$per = 5;
$start = ($page-1)*$per;

$totalRes = $conn->query("SELECT COUNT(*) as total FROM pegawai");
$total = $totalRes->fetch_assoc()['total'];
$pages = ceil($total/$per);

$res = $conn->query("SELECT * FROM pegawai ORDER BY id DESC LIMIT $start,$per");

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3><i class="bi bi-people"></i>Pegawai</h3>
  <?php if($_SESSION['role']=='admin'): ?>
    <a href="pegawai/add.php" class="btn btn-primary">+ Entri Pegawai</a>
  <?php endif; ?>
</div>

<input class="form-control mb-3" id="cari" placeholder="Cari pegawai ..." onkeyup="filterList()">

<div id="list">
<?php while($row = $res->fetch_assoc()): ?>
  <div class="card card-pegawai mb-3 p-2">
    <div class="d-flex align-items-center">
      <img src="<?= htmlspecialchars($row['photo']?:'assets/img/avatar.png') ?>" class="avatar me-3" alt="avatar">
      <div class="flex-grow-1">
        <div><strong>ID-<?=sprintf('%05d',$row['id'])?> - <?=htmlspecialchars($row['nama'])?></strong></div>
        <div class="text-muted"><?=htmlspecialchars($row['jabatan'])?></div>
      </div>
      <div class="d-flex gap-2 ms-3">
        <a href="pegawai/detail.php?id=<?=$row['id']?>" class="btn btn-sm btn-primary btn-sm-rounded">Detail</a>
        <?php if($_SESSION['role']=='admin'): ?>
          <a href="pegawai/edit.php?id=<?=$row['id']?>" class="btn btn-sm btn-success btn-sm-rounded">Ubah</a>
          <a href="pegawai/delete.php?id=<?=$row['id']?>" onclick="return confirm('Yakin ingin dihapus?')" class="btn btn-sm btn-danger btn-sm-rounded">Hapus</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>

<nav>
  <ul class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
      <li class="page-item <?=($i==$page)?'active':''?>"><a class="page-link" href="?page=<?=$i?>"><?=$i?></a></li>
    <?php endfor; ?>
  </ul>
</nav>

<script>
function filterList(){
  var q = document.getElementById('cari').value.toLowerCase();
  var cards = document.querySelectorAll('#list .card-pegawai');
  cards.forEach(c=>{
    if(c.innerText.toLowerCase().indexOf(q)===-1) c.style.display='none'; else c.style.display='';
  });
}
</script>

<?php include 'includes/footer.php'; ?>
