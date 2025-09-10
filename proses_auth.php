
<?php
require 'includes/config.php';
session_start();
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}
$username = $conn->real_escape_string($_POST['username']);
$password = $_POST['password'];

$sql = "SELECT id, username, password, role FROM users WHERE username='$username' LIMIT 1";
$res = $conn->query($sql);
if($res && $res->num_rows == 1) {
    $row = $res->fetch_assoc();
    // password stored as password_hash; if you used plain text, adjust accordingly
    if (password_verify($password, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        header('Location: dashboard.php');
        exit;
    }
}
header('Location: login.php?error=Login+gagal');
exit;
