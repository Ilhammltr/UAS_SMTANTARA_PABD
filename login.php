
<?php
require 'includes/config.php';
session_start();
if(isset($_SESSION['user'])) header('Location: dashboard.php');
$err = '';
if(isset($_GET['error'])) $err = $_GET['error'];
include 'includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4>Login</h4>
      <?php if($err): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
      <?php endif; ?>
      <form action="proses_auth.php" method="post">
        <div class="mb-3">
          <label>Username</label>
          <input name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Login</button>
        <a href="registrasi.php" class="btn btn-link">Registrasi</a>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
