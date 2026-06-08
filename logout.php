<?php
// logout.php
session_start();

// Hapus semua session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: index.php");
exit;
?>
