<?php
require 'includes/config.php';
session_start();
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $conn->real_escape_string($_POST['username']);
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = in_array($_POST['role'], ['admin','user']) ? $_POST['role'] : 'user';
    $conn->query("INSERT INTO users (username,password,role) VALUES ('$u','$p','$role')");
    header('Location: login.php');
    exit;
}
include 'includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4>Registrasi</h4>
      <form method="post">
        <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
        <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
        <div class="mb-3">
          <label>Role</label>
          <select name="role" class="form-select">
            <option value="user">User (batasan)</option>
            <option value="admin">Administrator</option>
          </select>
        </div>
        <button class="btn btn-primary">Daftar</button>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
