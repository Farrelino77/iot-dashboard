<?php
session_start();

// Hapus semua session
$_SESSION = [];      // Kosongkan array session
session_unset();     // Hapus variabel session
session_destroy();   // Hancurkan session

// Redirect ke halaman login
header('Location: login.php'); 
exit;
?>
