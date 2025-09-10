
<?php
require '../includes/config.php';
session_start();
if(!isset($_SESSION['user']) || $_SESSION['role']!=='admin') { header('Location: ../dashboard.php'); exit; }
$id = intval($_GET['id']);
$conn->query("DELETE FROM pegawai WHERE id=$id");
header('Location: ../dashboard.php');
exit;
