<?php
// config/middleware.php
session_start(); // WAJIB

function isLoggedIn() {
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: ../public/login.php");
        exit;
    }
}

function isAdmin() {
    if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../public/login.php");
        exit;
    }
}
?>
