<?php
session_start();
session_destroy();
session_unset();

// setelah logout arahkan ke halaman login (index.php)
header("Location: index.php");
exit;
