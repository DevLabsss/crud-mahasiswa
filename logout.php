<?php
// ============================================
// logout.php - Menghancurkan Session & Redirect
// ============================================
session_start();
$_SESSION = [];
session_unset();
session_destroy();

header("Location: login.php");
exit;
?>
