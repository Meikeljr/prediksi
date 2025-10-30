<?php
// logout.php
require_once 'config.php';

// Hapus Sesi
$_SESSION = array();
session_destroy();

// Arahkan ke halaman login
header("location: index.php");
exit;
?>