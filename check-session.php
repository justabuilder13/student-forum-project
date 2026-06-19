<?php

// =========================================================
// Verification de session (a inclure en haut des pages
// reservees aux membres connectes).
// Redirige vers login.php si la session n'est pas valide.
// =========================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['fingerPrint']) || $_SESSION['fingerPrint'] !== md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR'])) {
    header('location:login.php');
    exit;
}

?>
